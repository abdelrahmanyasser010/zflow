<?php

namespace App\Mail;

use App\Models\ConsultationBooking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeEncrypted;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Queue\SerializesModels;

class NewConsultationBooking extends Mailable implements ShouldBeEncrypted, ShouldQueue
{
    use Queueable, SerializesModels, TracksLeadDelivery;

    public string $deliveryChannel = 'internal';

    public function __construct(public ConsultationBooking $booking)
    {
        $this->queue = 'notifications';
        $this->tries = 3;
        $this->backoff = 30;
        $this->locale($this->bookingLocale());
    }

    public function envelope(): Envelope
    {
        $serviceLabel = $this->getServiceLabel();

        return new Envelope(
            subject: "New Consultation Request — {$serviceLabel}",
            replyTo: [new Address($this->booking->email, $this->booking->name)],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.consultation-booking',
            with: [
                'booking' => $this->booking,
                'serviceLabel' => $this->getServiceLabel(),
            ],
        );
    }

    public function getServiceLabel(): string
    {
        $legacy = ['web' => 'website_ecommerce', 'software' => 'custom_software', 'it' => 'it_services'];
        $key = $legacy[$this->booking->service] ?? $this->booking->service;
        $services = config('booking.services', []);
        $service = collect($services)->firstWhere('key', $key);

        if ($service && isset($service['key'])) {
            return __("site.booking.services.{$key}.title", [], $this->bookingLocale());
        }

        return $this->booking->service;
    }

    public function getServiceLabelTranslationKey(): string
    {
        $legacy = ['web' => 'website_ecommerce', 'software' => 'custom_software', 'it' => 'it_services'];
        $key = $legacy[$this->booking->service] ?? $this->booking->service;
        $services = config('booking.services', []);
        $service = collect($services)->firstWhere('key', $key);

        if ($service && isset($service['key'])) {
            return "site.booking.services.{$key}.title";
        }

        return $this->booking->service;
    }

    private function bookingLocale(): string
    {
        return in_array($this->booking->locale, ['en', 'ar'], true)
            ? $this->booking->locale
            : config('app.fallback_locale');
    }
}
