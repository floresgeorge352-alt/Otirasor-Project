<?php

namespace App\Services;

use App\Events\AccommodationAvailabilityChanged;
use App\Models\Accommodation;
use App\Models\Booking;
use App\Models\ReservationHold;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class AvailabilityService
{
    /**
     * Accommodation IDs na may confirmed/pending booking sa given date range.
     */
    public function bookedAccommodationIds(
        string $checkIn,
        string $checkOut,
        ?int $excludeBookingId = null
    ): array {
        return Booking::query()
            ->whereIn('status', ['Pending', 'Confirmed', 'Checked In', 'Pending Cancellation'])
            ->when($excludeBookingId, fn ($q) => $q->where('id', '!=', $excludeBookingId))
            ->where('check_in', '<', $checkOut)
            ->where('check_out', '>', $checkIn)
            ->get()
            ->flatMap(function ($b) {
                // Use relationship method (with parentheses) para hindi ma-override ng legacy string attribute
                $ids = $b->accommodations()->pluck('accommodations.id')->toArray();

                // Fallback: comma-separated names from legacy attribute
                if (empty($ids)) {
                    $raw = $b->getAttributes()['accommodations'] ?? null;
                    if ($raw) {
                        $names = array_filter(array_map('trim', explode(',', $raw)));
                        $ids = Accommodation::whereIn('name', $names)->pluck('id')->toArray();
                    }
                }

                return $ids;
            })
            ->unique()
            ->values()
            ->all();
    }

    /**
     * Accommodation IDs na may ACTIVE hold (ng ibang customer) sa given date range.
     * Hindi kasama ang sariling hold ng kasalukuyang user/session.
     */
    public function heldAccommodationIds(string $checkIn, string $checkOut): array
    {
        $currentUserId = Auth::id();
        $currentSessionId = session()->getId();

        return ReservationHold::query()
            ->active()
            ->where('check_in', '<', $checkOut)
            ->where('check_out', '>', $checkIn)
            // I-ignore LANG ang hold kung PAREHAS ang user_id at session_id
            // ng kasalukuyang viewer. Kung hindi pareho, ituring na "ibang tao".
            ->where(function ($q) use ($currentUserId, $currentSessionId) {
                $q->where(function ($inner) use ($currentUserId) {
                    if ($currentUserId) {
                        $inner->where('user_id', '!=', $currentUserId);
                    } else {
                        $inner->whereNull('user_id');
                    }
                })
                ->orWhere(function ($inner) use ($currentSessionId) {
                    $inner->where('session_id', '!=', $currentSessionId);
                });
            })
            ->get()
            ->flatMap(fn ($h) => $h->accommodation_ids ?? [])
            ->unique()
            ->values()
            ->all();
    }

    /**
     * Return array of accommodation IDs that are unavailable
     * for the given date range (booked OR held).
     */
    public function unavailableAccommodationIds(
        string $checkIn,
        string $checkOut,
        ?int $excludeBookingId = null
    ): array {
        ReservationHold::expireStale();

        $booked = $this->bookedAccommodationIds($checkIn, $checkOut, $excludeBookingId);
        $held = $this->heldAccommodationIds($checkIn, $checkOut);

        return array_values(array_unique(array_merge($booked, $held)));
    }

    /**
     * Check if any selected accommodation conflicts with
     * an active booking or hold for the given range.
     */
    public function hasConflict(
        array $accommodationIds,
        string $checkIn,
        string $checkOut,
        ?int $excludeBookingId = null
    ): bool {
        if (empty($accommodationIds)) {
            return false;
        }

        $unavailable = $this->unavailableAccommodationIds(
            $checkIn,
            $checkOut,
            $excludeBookingId
        );

        return count(array_intersect($accommodationIds, $unavailable)) > 0;
    }

    /**
     * Build a per-accommodation availability map for the
     * given date range. Returns array keyed by accommodation ID
     * with ['available' => bool, 'status' => string,
     *       'blocked_by_reservation' => bool, 'on_hold' => bool,
     *       'booking_status' => string|null].
     *
     * on_hold = true kapag HOLD lang ang dahilan (walang booking).
     * booking_status = 'Pending' o 'Confirmed' o null (kung walang booking).
     */
    public function map(
        string $checkIn,
        string $checkOut,
        ?Collection $accommodations = null
    ): array {
        $accommodations = $accommodations
            ?? Accommodation::orderBy('type')->orderBy('name')->get();

        ReservationHold::expireStale();

        // Kunin ang lahat ng conflicting bookings kasama ang status
        $conflictingBookings = Booking::query()
            ->whereIn('status', ['Pending', 'Confirmed', 'Checked In', 'Pending Cancellation'])
            ->where('check_in', '<', $checkOut)
            ->where('check_out', '>', $checkIn)
            ->get();

        // I-map ang accommodation ID => highest status (Confirmed > Pending > etc.)
        $bookedStatus = [];
        foreach ($conflictingBookings as $booking) {
            $ids = $booking->accommodations()->pluck('accommodations.id')->toArray();

            if (empty($ids)) {
                $raw = $booking->getAttributes()['accommodations'] ?? null;
                if ($raw) {
                    $names = array_filter(array_map('trim', explode(',', $raw)));
                    $ids = Accommodation::whereIn('name', $names)->pluck('id')->toArray();
                }
            }

            foreach ($ids as $id) {
                // Confirmed ang mananaig kung may multiple bookings sa parehong room
                if (!isset($bookedStatus[$id]) || $booking->status === 'Confirmed') {
                    $bookedStatus[$id] = $booking->status;
                }
            }
        }

        $held = array_flip($this->heldAccommodationIds($checkIn, $checkOut));

        $map = [];

        foreach ($accommodations as $accommodation) {
            $bookingStatus = $bookedStatus[$accommodation->id] ?? null;
            $isHeld = isset($held[$accommodation->id]);
            $isBooked = $bookingStatus !== null;
            $blocked = $isBooked || $isHeld;

            $available = $accommodation->status === 'available' && !$blocked;

            $map[$accommodation->id] = [
                'available' => $available,
                'status' => $accommodation->status,
                'blocked_by_reservation' => $blocked,
                // Confirmed booking ang mananaig sa hold
                'on_hold' => $isHeld && !$isBooked,
                'booking_status' => $bookingStatus, // 'Pending' | 'Confirmed' | null
            ];
        }

        return $map;
    }

    /**
     * Compute a numeric hash of availability for the given range.
     * Used by the public API so the frontend can detect changes
     * without re-fetching the full list.
     */
    public function hash(string $checkIn, string $checkOut): string
    {
        $map = $this->map($checkIn, $checkOut);
        ksort($map);

        return md5(json_encode($map));
    }

    /**
     * Broadcast availability change for a single accommodation.
     */
    public function notifyChange(int $accommodationId, bool $available): void
    {
        broadcast(new AccommodationAvailabilityChanged($accommodationId, $available));
    }

    /**
     * Broadcast availability change for all accommodations in a booking.
     * Called after approve / reject / checkout / cancel / no-show.
     */
    public function notifyBooking(Booking $booking, bool $available): void
    {
        $rooms = $booking->accommodations()->get();

        if ($rooms->isNotEmpty()) {
            foreach ($rooms as $room) {
                $this->notifyChange($room->id, $available);
            }
            return;
        }

        // Fallback: comma-separated accommodation names
        $names = array_filter(array_map('trim', explode(',', $booking->accommodations ?? '')));
        if (empty($names)) {
            return;
        }

        $ids = Accommodation::whereIn('name', $names)->pluck('id');
        foreach ($ids as $id) {
            $this->notifyChange((int) $id, $available);
        }
    }
}