<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Booking;
use App\Models\User;
use App\Models\Accommodation;
use App\Models\Fee;
use App\Models\ReservationHold;
use App\Notifications\NewBookingNotification;
use App\Notifications\CancellationRequestedNotification;
use App\Services\AvailabilityService;
use Barryvdh\DomPDF\Facade\Pdf;

class BookingController extends Controller
{
    /**
     * Inject the AvailabilityService for double-booking checks.
     */
    public function __construct(private AvailabilityService $availability) {}

    /**
     * Display the booking reservation form with real-time fee calculations.
     */
    public function create(Request $request)
    {
        $accommodations = $request->query('accommodations', '');
        $accommodations = array_filter(explode(',', $accommodations));
        $checkIn = $request->query('check_in', '');
        $checkOut = $request->query('check_out', '');

        $selectedAccommodations = Accommodation::whereIn('name', $accommodations)->get();

        $accommodationBreakdown = [];

        foreach ($accommodations as $selectedName) {
            $accommodation = $selectedAccommodations->firstWhere('name', $selectedName);

            if ($accommodation) {
                $accommodationBreakdown[] = [
                    'name' => $accommodation->name,
                    'price' => (float) $accommodation->price,
                    'type' => $accommodation->type ?? null,
                ];
            }
        }

        $accommodationTotal = $selectedAccommodations->sum('price');

        $userRewardPoints = auth()->check()
            ? (auth()->user()->reward_points ?? 0)
            : 0;

        $entranceAdultFee = (float) Fee::active()
            ->ofType('entrance')
            ->whereIn('applies_to', ['adult', 'all'])
            ->sum('amount');

        $entranceChildFee = (float) Fee::active()
            ->ofType('entrance')
            ->whereIn('applies_to', ['child', 'all'])
            ->sum('amount');

        $swimmingAdultFee = (float) Fee::active()
            ->ofType('swimming')
            ->whereIn('applies_to', ['adult', 'all'])
            ->sum('amount');

        $swimmingChildFee = (float) Fee::active()
            ->ofType('swimming')
            ->whereIn('applies_to', ['child', 'all'])
            ->sum('amount');

        $hasActivePromos = \App\Models\Promotion::where('is_active', true)
            ->where('valid_until', '>=', now()->toDateString())
            ->exists();

        return view('booking', compact(
            'accommodations',
            'selectedAccommodations',
            'accommodationBreakdown',
            'accommodationTotal',
            'checkIn',
            'checkOut',
            'userRewardPoints',
            'entranceAdultFee',
            'entranceChildFee',
            'swimmingAdultFee',
            'swimmingChildFee',
            'hasActivePromos'
        ));
    }

    /**
     * Store a new booking submission with GCash payment, Senior/PWD, Promo, and Rewards.
     */
    public function store(Request $request)
    {
        // 1. Validate ang lahat ng input kasama ang STRICT FULL NAME at 13-DIGIT GCASH REFERENCE VALIDATION
        $request->validate([
            // 👤 STRICT FULL NAME VALIDATION (AT LEAST FIRST NAME & LAST NAME)
            'guest_name' => [
                'required',
                'string',
                'max:255',
                'regex:/^[\pL\s\-]{2,}\s+[\pL\s\-]{2,}$/u',
            ],

            // 🇵🇭 SMART PHILIPPINE MOBILE NUMBER VALIDATION (Local 09 & International +639)
            'contact_number' => [
                'required',
                'string',
                'regex:/^(09|\+639)\d{9}$/',
            ],

            'number_of_adults' => 'required|integer|min:1',
            'number_of_kids' => 'required|integer|min:0',
            'check_in' => 'required|date',
            'check_out' => 'required|date|after:check_in',
            'payment_method' => 'required|in:GCash',

            // 💳 STRICT GCASH REFERENCE NUMBER VALIDATION (EXACTLY 13 NUMERIC DIGITS ONLY)
            'gcash_reference' => [
                'nullable',
                'required_if:payment_method,GCash',
                'digits:13',
                function ($attribute, $value, $fail) {
                    if ($value) {
                        $existing = Booking::where('gcash_reference', $value)->first();

                        if ($existing && $existing->user_id !== auth()->id()) {
                            $fail('The GCash reference number has already been used by another account.');
                        }
                    }
                },
            ],

            'gcash_proof' => 'nullable|required_if:payment_method,GCash|image|mimes:jpg,jpeg,png|max:5120',
            'accommodations' => 'required|array|min:1',
            'swimming_pool' => 'nullable|boolean',
            'pool_adults' => 'nullable|integer|min:0',
            'pool_kids' => 'nullable|integer|min:0',
            'promo_code' => 'nullable|string|max:50',
            'use_rewards' => 'nullable|boolean',
            'is_senior_pwd' => 'nullable|boolean',
            'senior_pwd_count' => 'nullable|required_if:is_senior_pwd,1|integer|min:1|max:100',
            'senior_pwd_id' => 'nullable|required_if:is_senior_pwd,1|string|max:100',
            'senior_pwd_id_proof' => 'nullable|required_if:is_senior_pwd,1|image|mimes:jpg,jpeg,png,webp|max:5120',
            'senior_pwd_others' => 'nullable|array',
            'senior_pwd_others.*.id' => 'required|string|max:100',
            'senior_pwd_others.*.proof' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
        ], [
            'guest_name.regex' => 'Please enter your full name (both First Name and Last Name). Single word names are not allowed.',
            'contact_number.regex' => 'Please enter a valid Philippine mobile number (e.g. 09123456789 or +639123456789).',
            'gcash_reference.digits' => 'The GCash reference number must be strictly and exactly 13 numeric digits.',
        ]);

        $selectedAccommodations = Accommodation::whereIn(
            'name',
            $request->accommodations
        )->get();

        $conflict = $this->availability->hasConflict(
            $selectedAccommodations->pluck('id')->all(),
            $request->check_in,
            $request->check_out
        );

        if ($conflict) {
            return back()
                ->withInput()
                ->with('error', 'One or more of the selected accommodations are already booked or on hold for those dates.');
        }

        $totalGuests = (int) $request->number_of_adults
            + (int) $request->number_of_kids;

        $accommodationTotal = $selectedAccommodations->sum('price');

        $numberOfAdults = (int) $request->number_of_adults;
        $numberOfKids = (int) $request->number_of_kids;

        $entranceAdultFee = (float) Fee::active()
            ->ofType('entrance')
            ->whereIn('applies_to', ['adult', 'all'])
            ->sum('amount');

        $entranceChildFee = (float) Fee::active()
            ->ofType('entrance')
            ->whereIn('applies_to', ['child', 'all'])
            ->sum('amount');

        $beachEntranceTotal =
            ($numberOfAdults * $entranceAdultFee) +
            ($numberOfKids * $entranceChildFee);

        $poolAdults = (int) ($request->pool_adults ?? 0);
        $poolKids = (int) ($request->pool_kids ?? 0);

        if (!$request->boolean('swimming_pool')) {
            $poolAdults = 0;
            $poolKids = 0;
        }

        $swimmingAdultFee = (float) Fee::active()
            ->ofType('swimming')
            ->whereIn('applies_to', ['adult', 'all'])
            ->sum('amount');

        $swimmingChildFee = (float) Fee::active()
            ->ofType('swimming')
            ->whereIn('applies_to', ['child', 'all'])
            ->sum('amount');

        $poolTotal =
            ($poolAdults * $swimmingAdultFee) +
            ($poolKids * $swimmingChildFee);

        $facilityTotal = $beachEntranceTotal + $poolTotal;
        $subtotal = $accommodationTotal + $facilityTotal;

        $isSeniorPwd = $request->boolean('is_senior_pwd');
        $seniorPwdId = $request->input('senior_pwd_id');
        $seniorPwdCount = $isSeniorPwd
            ? min(max(1, (int) $request->input('senior_pwd_count', 1)), max(1, $totalGuests))
            : 0;

        if ($isSeniorPwd && $seniorPwdCount > 1
            && count($request->input('senior_pwd_others', [])) < $seniorPwdCount - 1) {
            return back()
                ->withInput()
                ->with('error', 'Please provide an ID number and photo for each Senior / PWD guest.');
        }

        $rateData = [
            'accommodation_total' => $accommodationTotal,
            'adults' => $numberOfAdults,
            'kids' => $numberOfKids,
            'pool_adults' => $poolAdults,
            'pool_kids' => $poolKids,
            'entrance_adult_rate' => $entranceAdultFee,
            'entrance_child_rate' => $entranceChildFee,
            'swimming_adult_rate' => $swimmingAdultFee,
            'swimming_child_rate' => $swimmingChildFee,
        ];

        $discountAmount = 0;
        $promoCode = null;

        if ($request->filled('promo_code')) {
            $submittedPromo = strtoupper(trim($request->promo_code));

            $promo = \App\Models\Promotion::where('code', $submittedPromo)
                ->where('is_active', true)
                ->where('valid_until', '>=', now()->toDateString())
                ->first();

            if ($promo) {
                $promoCode = $promo->code;
                $discountAmount = ($subtotal * (float) $promo->discount_percentage) / 100;
            }
        }

        if ($discountAmount > 0 && $seniorPwdCount > 0) {
            $seniorOnly = Booking::computeBreakdown($rateData + [
                'senior_count' => $seniorPwdCount,
                'promo' => 0,
                'reward' => 0,
            ]);

            if ($seniorOnly['senior_benefit'] >= $discountAmount) {
                $discountAmount = 0;
                $promoCode = null;
            }
        }

        $rawRewardDiscount = 0;
        $availablePoints = 0;

        if ($request->boolean('use_rewards') && auth()->check()) {
            $availablePoints = (int) (auth()->user()->reward_points ?? 0);

            if ($availablePoints >= 100) {
                $rawRewardDiscount = ($availablePoints / 100) * 5;
            }
        }

        $final = Booking::computeBreakdown($rateData + [
            'senior_count' => $seniorPwdCount,
            'promo' => $discountAmount,
            'reward' => $rawRewardDiscount,
        ]);

        $rewardDiscount = $final['reward'];
        $rewardPointsUsed = 0;

        if ($rewardDiscount > 0) {
            $rewardPointsUsed = min((int) ceil(($rewardDiscount / 5) * 100), $availablePoints);
        }

        $gcashProof = null;
        if ($request->payment_method === 'GCash' && $request->hasFile('gcash_proof')) {
            $gcashProof = $request->file('gcash_proof')->store('gcash-proofs', 'public');
        }

        $seniorIdProof = null;
        if ($isSeniorPwd && $request->hasFile('senior_pwd_id_proof')) {
            $seniorIdProof = $request->file('senior_pwd_id_proof')->store('senior-pwd-proofs', 'public');
        }

        $seniorOthers = [];
        if ($isSeniorPwd && $seniorPwdCount > 1) {
            $others = array_slice($request->input('senior_pwd_others', []), 0, $seniorPwdCount - 1, true);

            foreach ($others as $i => $row) {
                $file = $request->file("senior_pwd_others.$i.proof");

                if ($file) {
                    $seniorOthers[] = [
                        'id' => $row['id'] ?? null,
                        'proof' => $file->store('senior-pwd-proofs', 'public'),
                    ];
                }
            }
        }

        $booking = DB::transaction(function () use (
            $request, $selectedAccommodations, $totalGuests, $numberOfAdults, $numberOfKids,
            $gcashProof, $seniorIdProof, $accommodationTotal, $facilityTotal, $poolAdults, $poolKids,
            $promoCode, $discountAmount, $isSeniorPwd, $seniorPwdId, $seniorPwdCount, $seniorOthers,
            $rewardPointsUsed, $rewardDiscount, $entranceAdultFee, $entranceChildFee,
            $swimmingAdultFee, $swimmingChildFee
        ) {
            $booking = Booking::create([
                'user_id' => auth()->id(),
                'guest_name' => $request->guest_name,
                'contact_number' => $request->contact_number,
                'number_of_guests' => $totalGuests,
                'number_of_adults' => $numberOfAdults,
                'number_of_kids' => $numberOfKids,
                'check_in' => $request->check_in,
                'check_out' => $request->check_out,
                'payment_method' => $request->payment_method,
                'gcash_reference' => $request->gcash_reference,
                'gcash_proof' => $gcashProof,
                'payment_status' => 'For Verification',
                'accommodation_total' => $accommodationTotal,
                'facility_total' => $facilityTotal,
                'entrance_adult_rate' => $entranceAdultFee,
                'entrance_child_rate' => $entranceChildFee,
                'swimming_adult_rate' => $swimmingAdultFee,
                'swimming_child_rate' => $swimmingChildFee,
                'pool_adults' => $poolAdults,
                'pool_kids' => $poolKids,
                'status' => 'Pending',
                'promo_code' => $promoCode,
                'discount_amount' => $discountAmount,
                'is_senior_pwd' => $isSeniorPwd,
                'senior_pwd_count' => $seniorPwdCount,
                'senior_pwd_id' => $seniorPwdId,
                'senior_pwd_id_proof' => $seniorIdProof,
                'senior_pwd_others' => $seniorOthers ?: null,
                'reward_points_used' => $rewardPointsUsed,
                'reward_discount' => $rewardDiscount,
            ]);

            foreach ($selectedAccommodations as $accommodation) {
                $booking->accommodations()->attach($accommodation->id, [
                    'price_at_booking' => $accommodation->price,
                ]);
            }

            if ($rewardPointsUsed > 0) {
                $user = auth()->user();
                $user->decrement('reward_points', $rewardPointsUsed);

                \App\Models\RewardPoint::create([
                    'user_id' => $user->id,
                    'booking_id' => $booking->id,
                    'points' => -$rewardPointsUsed,
                    'type' => 'redeemed_checkout',
                    'description' => 'Applied ₱' . number_format($rewardDiscount, 2) . ' discount to Booking #' . $booking->id,
                ]);
            }

            ReservationHold::where(function ($q) {
                $q->where('user_id', auth()->id())
                    ->orWhere('session_id', request()->session()->getId());
            })->whereNull('released_at')->update(['released_at' => now()]);

            \App\Models\PaymentLog::create([
                'booking_id' => $booking->id,
                'user_id' => auth()->id(),
                'payment_method' => 'GCash',
                'status' => 'For Verification',
                'reference_number' => $booking->gcash_reference,
                'remarks' => 'Initial GCash payment submitted by customer.',
            ]);

            User::where('role', 'admin')->get()->each(function ($admin) use ($booking) {
                $admin->notify(new NewBookingNotification($booking));
            });

            return $booking;
        });

        \App\Events\BookingCreated::dispatch($booking);
        \App\Events\DashboardStatsUpdated::dispatch();

        foreach ($selectedAccommodations as $acc) {
            $this->availability->notifyChange($acc->id, false);
        }

        return redirect()->route('booking.confirmation', $booking->id);
    }

    /**
     * Show booking confirmation and receipt summary page.
     */
    public function confirmation($bookingId)
    {
        $booking = Booking::findOrFail($bookingId);

        if ($booking->user_id !== auth()->id()) {
            abort(403);
        }

        $accommodations = $booking->accommodations()->get();
        $accommodationBreakdown = [];

        if ($accommodations->isNotEmpty()) {
            foreach ($accommodations as $accommodation) {
                $accommodationBreakdown[] = [
                    'name' => $accommodation->name,
                    'price' => (float) ($accommodation->pivot->price_at_booking ?? $accommodation->price),
                    'type' => $accommodation->type ?? null,
                ];
            }
        } else {
            $accommodationBreakdown[] = [
                'name' => 'Accommodation',
                'price' => (float) ($booking->accommodation_total ?? 0),
                'type' => null,
            ];
        }

        $currentEntranceAdultFee = (float) Fee::active()->ofType('entrance')->whereIn('applies_to', ['adult', 'all'])->sum('amount');
        $currentEntranceChildFee = (float) Fee::active()->ofType('entrance')->whereIn('applies_to', ['child', 'all'])->sum('amount');
        $currentSwimmingAdultFee = (float) Fee::active()->ofType('swimming')->whereIn('applies_to', ['adult', 'all'])->sum('amount');
        $currentSwimmingChildFee = (float) Fee::active()->ofType('swimming')->whereIn('applies_to', ['child', 'all'])->sum('amount');

        $entranceAdultFee = (float) ($booking->entrance_adult_rate ?? $currentEntranceAdultFee);
        $entranceChildFee = (float) ($booking->entrance_child_rate ?? $currentEntranceChildFee);
        $swimmingAdultFee = (float) ($booking->swimming_adult_rate ?? $currentSwimmingAdultFee);
        $swimmingChildFee = (float) ($booking->swimming_child_rate ?? $currentSwimmingChildFee);

        $beachEntranceTotal = ((int) $booking->number_of_adults * $entranceAdultFee) + ((int) $booking->number_of_kids * $entranceChildFee);
        $poolTotal = ((int) $booking->pool_adults * $swimmingAdultFee) + ((int) $booking->pool_kids * $swimmingChildFee);

        $breakdown = $booking->breakdown;
        $grandTotal = $breakdown['total'];
        $seniorDiscount = $breakdown['senior_benefit'];

        return view('booking-confirmation', compact(
            'booking', 'accommodationBreakdown', 'entranceAdultFee', 'entranceChildFee',
            'swimmingAdultFee', 'swimmingChildFee', 'beachEntranceTotal', 'poolTotal', 'grandTotal', 'seniorDiscount'
        ));
    }

    /**
     * Real-time status checking endpoint for booking confirmation page.
     */
    public function status($bookingId)
    {
        $booking = Booking::where('id', $bookingId)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $paymentRejected = $booking->status === 'Pending' && $booking->payment_method === 'GCash' && $booking->payment_status === 'Rejected';
        
        $rejectedSeniorsCount = $booking->status === 'Pending'
            ? collect($booking->senior_entries ?? [])->filter(fn($e) => ($e['status'] ?? null) === 'Rejected')->count()
            : 0;

        $actionNeeded = $paymentRejected || ($rejectedSeniorsCount > 0);

        return response()->json([
            'status' => $booking->status,
            'payment_status' => $booking->payment_status,
            'rejection_reason' => $booking->rejection_reason,
            'action_needed' => $actionNeeded,
            'rejected_seniors_count' => $rejectedSeniorsCount,
            'receipt_number' => $booking->receipt_number ?: 'ER-' . str_pad($booking->id, 5, '0', STR_PAD_LEFT),
            'updated_at' => optional($booking->updated_at)->format('F d, Y h:i A'),
        ])->header('Cache-Control', 'no-store, no-cache, must-revalidate');
    }

    /**
     * Generate and download PDF Electronic Receipt (Accessible to Customer & Staff/Admin).
     */
    public function receipt($bookingId)
    {
        $booking = Booking::with('accommodations')->findOrFail($bookingId);

        if ($booking->user_id !== auth()->id() && !in_array(auth()->user()->role, ['admin', 'employee'], true)) {
            abort(403);
        }

        if (!in_array($booking->status, ['Confirmed', 'Checked In', 'Checked Out', 'Completed'], true)) {
            return back()->with('error', 'Electronic receipt is only available for confirmed or completed bookings.');
        }

        if (!$booking->receipt_number) {
            $booking->update([
                'receipt_number' => 'ER-' . str_pad($booking->id, 5, '0', STR_PAD_LEFT),
                'receipt_generated_at' => now(),
            ]);
            $booking->refresh();
        }

        $pdf = Pdf::loadView('customer.receipt', compact('booking'));
        $pdf->setPaper('A4', 'portrait');

        return $pdf->download('Receipt-' . $booking->receipt_number . '.pdf');
    }

    /**
     * Generate and download PDF Invoice (Accessible to Customer & Staff/Admin).
     */
    public function invoice($bookingId)
    {
        $booking = Booking::with('accommodations')->findOrFail($bookingId);

        if ($booking->user_id !== auth()->id() && !in_array(auth()->user()->role, ['admin', 'employee'], true)) {
            abort(403);
        }

        $pdf = Pdf::loadView('customer.invoice-pdf', compact('booking'));
        $pdf->setPaper('A4', 'portrait');

        return $pdf->download('Invoice-' . str_pad($booking->id, 5, '0', STR_PAD_LEFT) . '.pdf');
    }

    /**
     * Check promotion code validity via AJAX.
     */
    public function checkPromo(Request $request)
    {
        $code = strtoupper(trim($request->query('code')));

        $promo = \App\Models\Promotion::where('code', $code)
            ->where('is_active', true)
            ->where('valid_until', '>=', now()->toDateString())
            ->first();

        if ($promo) {
            return response()->json([
                'valid' => true,
                'discount' => $promo->discount_percentage,
            ]);
        }

        return response()->json(['valid' => false]);
    }

    /**
     * Customer requests booking cancellation.
     */
    public function requestCancellation(Request $request, $bookingId)
    {
        $booking = Booking::where('id', $bookingId)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        if ($booking->status !== 'Confirmed') {
            return back()->with('error', 'Only confirmed bookings can request cancellation.');
        }

        if ($booking->cancellation_status === 'Pending') {
            return back()->with('error', 'A cancellation request is already pending.');
        }

        $request->validate([
            'cancellation_reason' => 'required|string|max:500',
        ]);

        DB::transaction(function () use ($booking, $request) {
            $booking->update([
                'status' => 'Pending Cancellation',
                'cancellation_requested_at' => now(),
                'cancellation_reason' => $request->cancellation_reason,
                'cancellation_status' => 'Pending',
            ]);

            User::where('role', 'admin')->get()->each(function ($admin) use ($booking) {
                $admin->notify(new CancellationRequestedNotification($booking));
            });
        });

        return back()->with('success', 'Your cancellation request has been submitted.');
    }
}