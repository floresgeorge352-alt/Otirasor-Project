<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue; // <-- IDINAGDAG ITO
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ReservationApproved extends Mailable implements ShouldQueue // <-- IDINAGDAG ANG implements ShouldQueue
{
    use Queueable, SerializesModels;

    public Booking $booking;

    public function __construct(Booking $booking)
    {
        $this->booking = $booking;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your Otirasor Beach Reservation Has Been Approved',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.reservation-approved',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}