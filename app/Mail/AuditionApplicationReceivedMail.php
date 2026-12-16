<?php

namespace App\Mail;

use App\Models\AuditionApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AuditionApplicationReceivedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public AuditionApplication $application)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New Audition Application: ' . $this->application->castingCall->title . ' — ' . $this->application->applicant_name,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.audition-received',
        );
    }
}
