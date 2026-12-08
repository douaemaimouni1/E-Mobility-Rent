<?php

namespace App\Mail;

use App\Models\Reservation;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class ConfirmationClientMail extends Mailable
{
    public function __construct(public Reservation $reservation)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Votre réservation est confirmée'
        );
    }

    public function content(): Content
    {
        return new Content(markdown: 'emails.confirmation-client');
    }
}