<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Booking;
use App\Models\User;
use App\Models\RewardPoint;
use App\Models\AuditLog;
use App\Notifications\CancellationRequestedNotification;
use App\Notifications\RefundRequestedNotification;
use Illuminate\Http\Request;

class CustomerBookingController extends Controller
{
    // =========================================================
    // CUSTOMER MY BOOKINGS (SERVER-SIDE SEARCH ACROSS ALL PAGES)
    // =========================================================

    public function index(Request $request)
    {
        $search = trim($request->query('search', ''));
        $status = $request->query('status', '');
        $openBookingId = $request->query('open_booking', $request->query('booking_id'));

        $query = Booking::where('user_id', Auth::id())
            ->with([
                'accommodations',
                'paymentLogs',
                'review',
            ]);

        // ✅ SERVER-SIDE SEARCH ACROSS ALL 100+ BOOKINGS IN DATABASE
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('id', 'like', '%' . $search . '%')
                  ->orWhere('guest_name', 'like', '%' . $search . '%')
                  ->orWhere('accommodations', 'like', '%' . $search . '%')
                  ->orWhere('gcash_reference', 'like', '%' . $search . '%');
            });
        }

        // ✅ STATUS FILTER ACROSS ALL PAGES
        if ($status !== '') {
            $query->where('status', $status);
        }

        if ($openBookingId) {
            // ✅ AUTO-PLACE NOTIFICATION BOOKING AT THE VERY TOP OF PAGE 1
            $query->orderByRaw("CASE WHEN id = ? THEN 0 ELSE 1 END", [(int) $openBookingId]);
        }

        $bookings = $query->latest('id')->paginate(5)->withQueryString();

        return view('customer.bookings', compact('bookings', 'search', 'status'));
    }

    // =========================================================
    // CUSTOMER NOTIFICATIONS WITH 1-CLICK DIRECT JUMP TO BOOKING
    // =========================================================

    public function notifications()
    {
        $notifications = auth()->user()->notifications()->latest()->get();

        return view('customer.notifications', compact('notifications'));
    }

    public function openNotification($notification)
    {
        $notification = auth()->user()
            ->notifications()
            ->findOrFail($notification);

        $notification->markAsRead();

        // ✅ 1-CLICK DIRECT JUMP: Kumuha ng booking_id mula sa notification
        $bookingId = $notification->data['booking_id'] ?? null;

        if ($bookingId) {
            return redirect('/my-bookings?open_booking=' . $bookingId);
        }

        return redirect('/my-bookings');
    }

    // =========================================================
    // MARK ALL NOTIFICATIONS AS READ
    // =========================================================

    public function markAllAsRead()
    {
        auth()->user()->unreadNotifications->markAllAsRead();

        return back()->with('success', 'All notifications marked as read.');
    }

    // =========================================================
    // CUSTOMER CANCELLATION REQUEST
    // =========================================================

    public function requestCancellation(Request $request, Booking $booking)
    {
        if ($booking->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        if ($booking->status !== 'Confirmed') {
            return back()->with(
                'error',
                'Only confirmed bookings can request cancellation.'
            );
        }

        if ($booking->cancellation_status === 'Pending') {
            return back()->with(
                'error',
                'A cancellation request is already pending.'
            );
        }

        $request->validate([
            'cancellation_reason' => 'required|string|max:500',
        ]);

        DB::transaction(function () use ($booking, $request) {

            $booking->update([
                'status' => 'Pending Cancellation',
                'cancellation_status' => 'Pending',
                'cancellation_reason' => $request->cancellation_reason,
                'cancellation_requested_at' => now(),
            ]);

            User::where('role', 'admin')->get()->each(
                function ($admin) use ($booking) {
                    $admin->notify(
                        new CancellationRequestedNotification($booking)
                    );
                }
            );
        });

        return back()->with(
            'success',
            'Cancellation request submitted. Please wait for admin approval.'
        );
    }

    // =========================================================
    // CUSTOMER REFUND REQUEST
    // =========================================================

    public function requestRefund(Request $request, Booking $booking)
    {
        if ($booking->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        if (!in_array($booking->status, [
            'Confirmed',
            'Checked Out',
            'Cancelled',
            'Pending Cancellation',
        ])) {
            return back()->with(
                'error',
                'This booking is not eligible for a refund.'
            );
        }

        if ($booking->refund_status === 'Pending') {
            return back()->with(
                'error',
                'You already have a pending refund request.'
            );
        }

        $request->validate([
            'refund_request_reason' => 'required|string|max:500',
        ]);

        $booking->update([
            'refund_status' => 'Pending',
            'refund_request_reason' => $request->refund_request_reason,
        ]);

        User::where('role', 'admin')->get()->each(
            function ($admin) use ($booking) {
                $admin->notify(
                    new RefundRequestedNotification($booking)
                );
            }
        );

        return back()->with(
            'success',
            'Your refund request has been submitted. Please wait for admin approval.'
        );
    }

    // =========================================================
    // CUSTOMER RESUBMIT GCASH PAYMENT PROOF
    // =========================================================

    public function resubmitPayment(Request $request, Booking $booking)
    {
        if ($booking->user_id !== Auth::id()) {
            abort(403, 'Unauthorized.');
        }

        if (!in_array($booking->payment_status, ['Rejected', 'For Verification'], true)) {
            return back()->with('error', 'This booking is not open for payment resubmission.');
        }

        if ($booking->payment_method !== 'GCash') {
            return back()->with('error', 'Only GCash payments can resubmit proof.');
        }

        $request->validate([
            'gcash_reference' => 'required|string|max:255',
            'gcash_proof'     => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        $oldValues = [
            'payment_status'  => $booking->payment_status,
            'gcash_reference' => $booking->gcash_reference,
            'gcash_proof'     => $booking->gcash_proof,
        ];

        $newProofPath = $request->file('gcash_proof')->store('gcash-proofs', 'public');

        $booking->update([
            'gcash_reference'          => $request->gcash_reference,
            'gcash_proof'              => $newProofPath,
            'payment_status'           => 'For Verification',
            'payment_rejection_reason' => null,
        ]);

        AuditLog::create([
            'user_id'    => Auth::id(),
            'action'     => 'customer_resubmit_payment',
            'model_type' => Booking::class,
            'model_id'   => $booking->id,
            'old_values' => $oldValues,
            'new_values' => [
                'payment_status'  => 'For Verification',
                'gcash_reference' => $request->gcash_reference,
                'gcash_proof'     => $newProofPath,
            ],
            'ip_address' => request()->ip(),
        ]);

        \App\Models\PaymentLog::create([
            'booking_id'       => $booking->id,
            'user_id'          => Auth::id(),
            'payment_method'   => $booking->payment_method,
            'status'           => 'For Verification',
            'reference_number' => $request->gcash_reference,
            'remarks'          => 'Customer resubmitted payment proof.',
            'proof_path'       => $newProofPath,
        ]);

        return back()->with('success', 'Payment proof resubmitted! Please wait for admin verification.');
    }

    // =========================================================
    // CUSTOMER RESUBMIT SENIOR / PWD ID PROOF
    // =========================================================

    public function resubmitSenior(Request $request, Booking $booking, int $index)
    {
        if ($booking->user_id !== Auth::id()) {
            abort(403, 'Unauthorized.');
        }

        if ($booking->status !== 'Pending') {
            return back()->with('error', 'This booking is no longer open for resubmission.');
        }

        $request->validate([
            'senior_id'    => 'required|string|max:100',
            'senior_proof' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $newProofPath = $request->file('senior_proof')->store('senior-pwd-proofs', 'public');

        if ($index === 0) {
            $booking->update([
                'senior_pwd_id'               => $request->senior_id,
                'senior_pwd_id_proof'         => $newProofPath,
                'senior_pwd_status'           => 'Resubmitted',
                'senior_pwd_rejection_reason' => null,
            ]);
        } else {
            $others = $booking->senior_pwd_others ?? [];
            $key = $index - 1;

            if (isset($others[$key])) {
                $others[$key]['id']               = $request->senior_id;
                $others[$key]['proof']            = $newProofPath;
                $others[$key]['status']           = 'Resubmitted';
                $others[$key]['rejection_reason'] = null;

                $booking->update(['senior_pwd_others' => $others]);
            }
        }

        AuditLog::create([
            'user_id'    => Auth::id(),
            'action'     => 'customer_resubmit_senior_proof',
            'model_type' => Booking::class,
            'model_id'   => $booking->id,
            'old_values' => ['index' => $index],
            'new_values' => [
                'index'  => $index,
                'id'     => $request->senior_id,
                'proof'  => $newProofPath,
                'status' => $newProofPath,
            ],
            'ip_address' => request()->ip(),
        ]);

        return back()->with('success', 'Senior / PWD ID #' . ($index + 1) . ' resubmitted! Please wait for admin review.');
    }
}