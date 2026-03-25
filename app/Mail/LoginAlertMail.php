<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Content;

class WelcomeMail extends Mailable
{
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Welcome to the platform',
        );
    }

   public function content(): Content
{
    return new Content(
        view: 'emails.login', // ✅ nombre correcto
    );
}
}

