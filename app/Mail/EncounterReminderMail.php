<?php

namespace App\Mail;

use App\Models\Encounter;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class EncounterReminderMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Encounter $encounter,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Reminder: Upcoming Encounter',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.encounter-reminder',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
