<?php

namespace App\Notifications;

use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PaymentRejectedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Booking $booking)
    {
    }

    public function via($notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        $b = $this->booking;
        $reason = trim((string) $b->payment_rejection_reason) !== ''
            ? $b->payment_rejection_reason
            : 'No reason provided.';
        $checkIn = Carbon::parse($b->check_in)->format('M d, Y');
        $checkOut = Carbon::parse($b->check_out)->format('M d, Y');

        return (new MailMessage)
            ->subject('Action Needed: Payment Rejected - Booking #' . $b->id)
            ->greeting('Hello ' . $notifiable->name . '!')
            ->line('Your ' . $b->payment_method . ' payment for **Booking #' . $b->id . '** has been rejected.')
            ->line('**Reason:** ' . $reason)
            ->line('**Booking #' . $b->id . '** · ' . $b->accommodations . ' · ' . $checkIn . ' to ' . $checkOut)
            ->line('Please re-upload a correct proof of payment so we can verify your booking.')
            ->action('📤 Re-upload Proof', url('/booking/confirmation/' . $b->id))
            ->salutation('Thank you, ' . config('app.name'));
    }

    public function toArray($notifiable): array
    {
        return [
            'booking_id' => $this->booking->id,
            'type' => 'payment_rejected',
            'message' => 'Your payment for Booking #' . $this->booking->id . ' has been rejected. Please re-upload a correct proof.',
            'url' => '/booking/confirmation/' . $this->booking->id,
        ];
    }
}