<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Queue\SerializesModels;

class CustomerEnquiryMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public array $enquiry,
        public array $documentPaths = [],
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New customer enquiry from ' . $this->enquiry['name'],
            replyTo: [$this->enquiry['email']],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.customer-enquiry',
        );
    }

    public function attachments(): array
    {
        return collect($this->documentPaths)
            ->map(fn (string $path) => Attachment::fromPath($path))
            ->all();
    }
}
