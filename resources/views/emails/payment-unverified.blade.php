@component('mail::message')
# Payment Verification Status Reverted

Dear {{ $booking->guest_name }},

We would like to inform you that the verification status for your payment on **Booking #{{ $booking->id }}** has been reverted to **For Verification** by our management team for further review.

**Booking Summary:**
- **Booking ID:** #{{ $booking->id }}
- **Accommodation:** {{ $booking->accommodations }}
- **Check-in Date:** {{ $booking->check_in }}
- **Check-out Date:** {{ $booking->check_out }}

If any additional verification or action is needed, we will notify you shortly. You may also check your booking status through your dashboard.

@component('mail::button', ['url' => config('app.url') . '/my-bookings'])
View My Bookings
@endcomponent

Thank you for your understanding.

Best regards,  
**{{ config('app.name', 'Otirasor Beach and Resort') }}**
@endcomponent