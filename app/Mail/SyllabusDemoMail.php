<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * UNIT IV: Email simulation.
 *
 * With MAIL_MAILER=log in .env, Mail::send writes the email content to
 * storage/logs/laravel.log instead of sending through a real SMTP server.
 */
class SyllabusDemoMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public array $contactData)
    {
        //
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'CXM syllabus demo email');
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.syllabus-demo',
            with: ['contactData' => $this->contactData]
        );
    }
}
