<?php

namespace App\Mail;

use App\Models\ConsultationBooking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeEncrypted;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ConsultationRequestReceived extends Mailable implements ShouldBeEncrypted, ShouldQueue
{
    use Queueable, SerializesModels, TracksLeadDelivery;

    public string $deliveryChannel = 'customer';

    public function __construct(public ConsultationBooking $booking)
    {
        $this->queue = 'notifications';
        $this->tries = 3;
        $this->backoff = 30;
        $this->locale(in_array($booking->locale, ['en', 'ar'], true) ? $booking->locale : 'en');
    }

    public function envelope(): Envelope
    {
        $subject = $this->booking->locale === 'ar'
            ? 'تم استلام طلب الاستشارة | ZFlow'
            : "We've received your consultation request | ZFlow";

        return new Envelope(subject: $subject);
    }

    public function content(): Content
    {
        $services = config('booking.services', []);
        $legacy = ['web' => 'website_ecommerce', 'software' => 'custom_software', 'it' => 'it_services'];
        $key = $legacy[$this->booking->service] ?? $this->booking->service;
        $service = collect($services)->firstWhere('key', $key);
        $locale = $this->booking->locale === 'ar' ? 'ar' : 'en';

        return new Content(view: 'emails.consultation-received', with: [
            'booking' => $this->booking,
            'locale' => $locale,
            'serviceLabel' => $service ? __("site.booking.services.{$key}.title", [], $locale) : $this->booking->service,
            'firstName' => trim(explode(' ', trim($this->booking->name))[0] ?? ''),
        ]);
    }
}
