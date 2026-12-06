<?php

namespace App\Http\Controllers;

use App\Models\Accommodation;
use App\Models\ReservationHold;
use App\Services\AvailabilityService;
use Illuminate\Http\Request;

class AccommodationController extends Controller
{
    public function __construct(private AvailabilityService $availability) {}

    public function index(Request $request)
    {
        $checkIn = $request->query('check_in', '');
        $checkOut = $request->query('check_out', '');

        if ($checkIn && $checkOut && strtotime($checkOut) <= strtotime($checkIn)) {
            $checkIn = '';
            $checkOut = '';
        }

        $currentCategory = $request->query('category', '');
        $roomType = $request->query('room_type', 'day_use');
        $search = trim($request->query('search', ''));
        $capacity = $request->query('capacity', '');

        $query = Accommodation::query()->orderBy('type')->orderBy('name');

        if ($currentCategory === 'rooms') {
            $query->where('type', 'Room');
            if ($roomType === 'day_use') $query->where('room_type', 'day_use');
            if ($roomType === 'overnight') $query->where('room_type', 'overnight');
        } elseif ($currentCategory === 'cottages') {
            $query->where('type', 'Cottage');
            if ($capacity !== '') $query->where('capacity', $capacity);
            $query->orderBy('capacity')->orderBy('name');
        } elseif ($currentCategory === 'halls') {
            $query->where('type', 'Function Hall');
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%');
            });
        }

        $databaseAccommodations = $query->paginate(12)->withQueryString();

        $availabilityMap = [];

        if ($checkIn && $checkOut) {
            $availabilityMap = $this->availability->map(
                $checkIn,
                $checkOut,
                $databaseAccommodations->getCollection()
            );
        }

        $accommodations = $databaseAccommodations->through(
            function ($accommodation) use ($availabilityMap) {
                $info = $availabilityMap[$accommodation->id] ?? null;

                if (! empty($info)) {
                    $available = $info['available'];
                    $onHold = ! $available && ! empty($info['on_hold']);
                    $bookingStatus = $info['booking_status'] ?? null; // NEW
                } else {
                    $available = $accommodation->status === 'available';
                    $onHold = false;
                    $bookingStatus = null; // NEW
                }

                return [
                    'id' => $accommodation->id,
                    'name' => $accommodation->name,
                    'description' => $accommodation->description,
                    'amenities' => $accommodation->amenities,
                    'price' => $accommodation->price,
                    'capacity' => $accommodation->capacity,
                    'type' => $accommodation->type,
                    'image' => $accommodation->image,
                    'available' => $available,
                    'on_hold' => $onHold,
                    'status' => $accommodation->status,
                    'booking_status' => $bookingStatus, // NEW
                ];
            }
        );

        return view('accommodations', compact(
            'accommodations',
            'checkIn',
            'checkOut'
        ));
    }

    public function availabilityCheck(Request $request)
    {
        $checkIn = $request->query('check_in', '');
        $checkOut = $request->query('check_out', '');

        if (!$checkIn || !$checkOut) {
            return response()->json(['rooms' => []]);
        }

        if (strtotime($checkOut) <= strtotime($checkIn)) {
            return response()->json(['rooms' => []]);
        }

        $accommodations = Accommodation::all();
        $map = $this->availability->map($checkIn, $checkOut, $accommodations);

        $activeHolds = ReservationHold::active()
            ->where('check_in', '<', $checkOut)
            ->where('check_out', '>', $checkIn)
            ->get();

        $rooms = $accommodations->map(function ($acc) use ($map, $activeHolds) {
            $info = $map[$acc->id] ?? null;
            $isHeld = !empty($info['on_hold']);
            $expiresAt = null;

            if ($isHeld) {
                $hold = $activeHolds->first(function ($h) use ($acc) {
                    return in_array($acc->id, (array) $h->accommodation_ids);
                });
                if ($hold) {
                    $expiresAt = $hold->expires_at->toIso8601String();
                }
            }

            return [
                'id' => $acc->id,
                'available' => $info['available'] ?? ($acc->status === 'available'),
                'on_hold' => $isHeld,
                'status' => $acc->status,
                'hold_expires_at' => $expiresAt,
                'booking_status' => $info['booking_status'] ?? null, // NEW
            ];
        });

        return response()->json(['rooms' => $rooms]);
    }
}