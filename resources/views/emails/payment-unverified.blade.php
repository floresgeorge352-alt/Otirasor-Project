@component('mail::message')
# Payment Verification Status Reverted

Hello {{ $booking->guest_name }}!

The verification status of your payment for **Booking #{{ $booking->id }}** was reverted to **For Verification** by our management team for further review.

**Booking Summary:**
- **Booking ID:** #{{ $booking->id }}
- **Accommodation:** {{ $booking->accommodations }}
- **Check-in:** {{ \Carbon\Carbon::parse($booking->check_in)->format('M d, Y') }}
- **Check-out:** {{ \Carbon\Carbon::parse($booking->check_out)->format('M d, Y') }}

You don't need to do anything right now. We'll notify you if we need more from you.

@component('mail::button', ['url' => url('/booking/confirmation/' . $booking->id)])
View Booking Status
@endcomponent

Thank you, {{ config('app.name') }}
@endcomponent