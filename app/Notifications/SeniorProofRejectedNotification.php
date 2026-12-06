<?php

namespace App\Notifications;

use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SeniorProofRejectedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Booking $booking,
        public int $index,
        public string $reason
    ) {
    }

    public function via($notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        $b = $this->booking->fresh();
        $url = url('/booking/confirmation/' . $b->id);
        $checkIn = Carbon::parse($b->check_in)->format('M d, Y');
        $checkOut = Carbon::parse($b->check_out)->format('M d, Y');

        $mail = (new MailMessage)
            ->subject('Action Needed: Senior / PWD ID Rejected - Booking #' . $b->id)
            ->greeting('Hello ' . $notifiable->name . '!')
            ->line('The following Senior / PWD ID photo(s) were rejected by the resort admin:');

        $listed = false;

        foreach (($b->senior_entries ?? []) as $i => $entry) {
            if (($entry['status'] ?? null) !== 'Rejected') {
                continue;
            }

            $reason = $entry['rejection_reason'] ?? ($i === $this->index ? $this->reason : null);
            $reason = trim((string) $reason) !== '' ? $reason : 'No reason provided.';

            $mail->line('**Senior / PWD #' . ($i + 1) . '** — ' . $reason);
            $listed = true;
        }

        if (!$listed) {
            $mail->line('**Senior / PWD #' . ($this->index + 1) . '** — ' . (trim($this->reason) !== '' ? $this->reason : 'No reason provided.'));
        }

        return $mail
            ->line('**Booking #' . $b->id . '** · ' . $b->accommodations . ' · ' . $checkIn . ' to ' . $checkOut)
            ->line('Please re-upload a clear photo of each rejected ID so we can verify your booking.')
            ->action('📤 Re-upload Senior / PWD ID', $url)
            ->salutation('Thank you, ' . config('app.name'));
    }

    public function toArray($notifiable): array
    {
        return [
            'booking_id' => $this->booking->id,
            'type' => 'senior_proof_rejected',
            'message' => 'Senior / PWD ID #' . ($this->index + 1) . ' for Booking #' . $this->booking->id . ' was rejected: ' . $this->reason . '. Click to re-upload.',
            'url' => '/booking/confirmation/' . $this->booking->id,
        ];
    }
}