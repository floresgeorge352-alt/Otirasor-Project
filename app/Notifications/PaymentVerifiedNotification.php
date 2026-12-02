<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;

class PaymentVerifiedNotification extends Notification implements ShouldBroadcast
{
    use Queueable;

    public $booking;

    public function __construct(Booking $booking)
    {
        $this->booking = $booking;
    }

    public function via($notifiable)
    {
        return ['database', 'broadcast'];
    }

    public function toArray($notifiable)
    {
        return [
            'booking_id' => $this->booking->id,
            'title' => 'Payment Verified',
            'message' => 'Your payment for Booking #' . $this->booking->id . ' has been verified.',
            'url' => url('/my-bookings'),
            'type' => 'payment_verified',
        ];
    }

    public function toBroadcast($notifiable)
    {
        return new BroadcastMessage([
            'booking_id' => $this->booking->id,
            'title' => 'Payment Verified',
            'message' => 'Your payment for Booking #' . $this->booking->id . ' has been verified.',
            'url' => url('/my-bookings'),
            'type' => 'payment_verified',
        ]);
    }
}