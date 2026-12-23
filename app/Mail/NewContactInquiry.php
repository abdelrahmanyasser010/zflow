<?php

namespace App\Mail;

use App\Models\ContactInquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeEncrypted;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewContactInquiry extends Mailable implements ShouldBeEncrypted, ShouldQueue
{
    use Queueable, SerializesModels, TracksLeadDelivery;

    public function __construct(public ContactInquiry $inquiry)
    {
        $this->queue = 'notifications';
        $this->tries = 3;
        $this->backoff = 30;
    }

    public function envelope(): Envelope
    {
        $typeLabel = $this->inquiry->type === 'discovery_call' ? 'Discovery Call Request' : 'General Inquiry';

        return new Envelope(
            subject: "[ZFlow] New {$typeLabel} #{$this->inquiry->id}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.contact-inquiry',
            with: ['inquiry' => $this->inquiry],
        );
    }
}
