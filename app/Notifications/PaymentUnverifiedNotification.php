<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;

class PaymentUnverifiedNotification extends Notification implements ShouldBroadcast
{
    use Queueable;

    public $booking;

    public function __construct(Booking $booking)
    {
        $this->booking = $booking;
    }

    // Idinagdag ang 'broadcast' para mag-push agad sa screen ng customer
    public function via($notifiable)
    {
        return ['database', 'broadcast'];
    }

    public function toArray($notifiable)
    {
        return [
            'booking_id' => $this->booking->id,
            'title' => 'Payment Status Reverted',
            'message' => 'Your payment status for Booking #' . $this->booking->id . ' has been reverted to For Verification for further review.',
            'url' => url('/my-bookings'),
            'type' => 'payment_unverified',
        ];
    }

    public function toBroadcast($notifiable)
    {
        return new BroadcastMessage([
            'booking_id' => $this->booking->id,
            'title' => 'Payment Status Reverted',
            'message' => 'Your payment status for Booking #' . $this->booking->id . ' has been reverted to For Verification for further review.',
            'url' => url('/my-bookings'),
            'type' => 'payment_unverified',
        ]);
    }
}