<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Booking;

class CustomerRequestController extends Controller
{
    // =========================================================
    // CUSTOMER MY REQUESTS (STRICTLY SHOWS REAL SUBMITTED REQUESTS ONLY)
    // =========================================================

    public function index(Request $request)
    {
        $search = trim($request->query('search', ''));

        // ✅ STRICT RULE: Lalabas LAMANG ang booking kung ang Customer Mismo ang nag-submit ng Reason
        $query = Booking::where('user_id', Auth::id())
            ->where(function($q) {
                $q->where(function($sub) {
                    $sub->whereNotNull('refund_request_reason')
                        ->where('refund_request_reason', '!=', '');
                })->orWhere(function($sub) {
                    $sub->whereNotNull('cancellation_reason')
                        ->where('cancellation_reason', '!=', '');
                });
            });

        // Search logic: Booking ID, Reason, or Reference No.
        if ($search !== '') {
            $query->where(function($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                  ->orWhere('refund_request_reason', 'like', "%{$search}%")
                  ->orWhere('cancellation_reason', 'like', "%{$search}%")
                  ->orWhere('refund_reference', 'like', "%{$search}%");
            });
        }

        $requests = $query->latest('updated_at')->paginate(10)->withQueryString();

        return view('customer.requests', compact('requests', 'search'));
    }
}