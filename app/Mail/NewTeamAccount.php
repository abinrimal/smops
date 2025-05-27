<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewTeamAccount extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $password;

    public function __construct($user, $password)
    {
        $this->user = $user;
        $this->password = $password;
    }

    // Define the email subject
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your Team Account Details',
        );
    }

    // Define which Blade view to use for the email content
    public function content(): Content
    {
        return new Content(
            view: 'emails.new-team-account',
        );
    }

    // No attachments for this mail
    public function attachments(): array
    {
        return [];
    }
}
