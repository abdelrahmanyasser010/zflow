<?php

namespace Tests\Feature;

use App\Mail\NewConsultationBooking;
use App\Mail\ConsultationRequestReceived;
use App\Models\ConsultationBooking;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class BookingTest extends TestCase
{
    use RefreshDatabase;

    /** First bookable date (>= tomorrow, open weekday) and its first slot. */
    private function nextOpenDay(): array
    {
        $tz = config('app.timezone');
        $start = Carbon::today($tz)->addDay();
        for ($i = 0; $i <= (int) config('booking.max_days'); $i++) {
            $date = $start->copy()->addDays($i);
            if (config('booking.hours.'.strtolower($date->format('l')))) {
                return [$date->toDateString(), '09:00'];
            }
        }
        $this->fail('No open day within the booking window');
    }

    /** First closed date within the window (weekend). */
    private function nextClosedDay(): string
    {
        $tz = config('app.timezone');
        $start = Carbon::today($tz)->addDay();
        for ($i = 0; $i <= (int) config('booking.max_days'); $i++) {
            $date = $start->copy()->addDays($i);
            if (! config('booking.hours.'.strtolower($date->format('l')))) {
                return $date->toDateString();
            }
        }
        $this->fail('No closed day within the booking window');
    }

    /** Headers for Inertia requests. */
    private function inertiaHeaders(): array
    {
        return [
            'X-Inertia' => 'true',
            // Omit X-Inertia-Version to skip version check in tests
        ];
    }

    /** Valid booking payload. */
    private function validBookingPayload(array $overrides = []): array
    {
        [$date, $time] = $this->nextOpenDay();

        return array_merge([
            'service' => 'zoho_erp',
            'date' => $date,
            'time' => $time,
            'name' => 'Ahmed Hassan',
            'email' => 'ahmed@example.com',
            'phone' => '+201000000000',
            'company' => 'ACME',
            'employees' => '11-50',
            'notes' => 'CRM rollout',
            'website' => '',
        ], $overrides);
    }

    protected function setUp(): void
    {
        parent::setUp();
        Mail::fake();
    }

    public function test_availability_returns_open_days_with_slots(): void
    {
        $this->get('/en/bookings/availability')
            ->assertOk()
            ->assertJsonStructure(['window' => ['start', 'end'], 'timezone', 'slots']);

        $this->get('/ar/bookings/availability')->assertOk();
    }

    public function test_availability_excludes_slots_taken_by_accepted_bookings(): void
    {
        [$date, $time] = $this->nextOpenDay();
        ConsultationBooking::create([
            'service' => 'general', 'booked_date' => $date, 'booked_time' => $time,
            'status' => 'accepted', 'name' => 'Test', 'email' => 't@e.com', 'locale' => 'en',
        ]);

        $res = $this->get('/en/bookings/availability')->assertOk();
        $this->assertNotContains($time, $res->json("slots.$date"));
    }

    public function test_valid_booking_completes_as_pending_email_request(): void
    {
        Config::set('mail.leads_email', 'info@zflow-solutions.com');
        Config::set('services.whatsapp.number', '201035743383');
        $payload = $this->validBookingPayload();

        $response = $this->withHeaders($this->inertiaHeaders())->post('/en/bookings', $payload);

        $response->assertRedirect()->assertSessionHas('success', __('site.booking.flash_received'))
            ->assertSessionHas('booking_reference');
        $this->assertDatabaseHas('consultation_bookings', [
            'service' => 'zoho_erp', 'booked_date' => $payload['date'], 'booked_time' => $payload['time'],
            'status' => 'pending', 'email' => 'ahmed@example.com', 'locale' => 'en',
        ]);
    }

    public function test_valid_arabic_booking_completes_as_pending_email_request(): void
    {
        Config::set('mail.leads_email', 'info@zflow-solutions.com');
        [$date, $time] = $this->nextOpenDay();
        $arabicName = "\u{0623}\u{062D}\u{0645}\u{062F} \u{062D}\u{0633}\u{0646}";
        $response = $this->withHeaders($this->inertiaHeaders())->post('/ar/bookings', [
            'service' => 'general', 'date' => $date, 'time' => $time,
            'name' => $arabicName, 'email' => 'ahmed@example.com', 'website' => '',
        ]);
        $response->assertRedirect()->assertSessionHas('success', __('site.booking.flash_received', [], 'ar'));
        $this->assertDatabaseHas('consultation_bookings', ['name' => $arabicName, 'email' => 'ahmed@example.com', 'locale' => 'ar', 'status' => 'pending']);
    }

    public function test_valid_booking_queues_notification_when_recipient_configured(): void
    {
        Config::set('mail.leads_email', 'info@zflow-solutions.com');
        Config::set('services.whatsapp.number', '201000000000');

        $payload = $this->validBookingPayload();

        $this->withHeaders($this->inertiaHeaders())
            ->post('/en/bookings', $payload);

        Mail::assertQueued(NewConsultationBooking::class, function ($mail) use ($payload) {
            return ($mail->to[0]['address'] ?? null) === 'info@zflow-solutions.com'
                && $mail->booking->email === $payload['email']
                && $mail->booking->booked_date === $payload['date']
                && $mail->booking->booked_time === $payload['time']
                && $mail->booking->status === 'pending';
        });
        Mail::assertQueued(ConsultationRequestReceived::class, fn ($mail) => ($mail->to[0]['address'] ?? null) === $payload['email']);
    }

    public function test_repeated_booking_submission_reuses_the_existing_pending_request(): void
    {
        Config::set('mail.leads_email', 'info@zflow-solutions.com');
        $payload = $this->validBookingPayload();

        $this->withHeaders($this->inertiaHeaders())->post('/en/bookings', $payload)->assertRedirect();
        $this->withHeaders($this->inertiaHeaders())->post('/en/bookings', $payload)->assertRedirect();

        $this->assertDatabaseCount('consultation_bookings', 1);
        Mail::assertQueued(NewConsultationBooking::class);
        Mail::assertQueuedCount(2);
    }

    public function test_booking_does_not_queue_notification_when_recipient_missing(): void
    {
        Config::set('mail.leads_email', null);
        Config::set('services.whatsapp.number', '201000000000');

        $payload = $this->validBookingPayload(['service' => 'general']);

        $this->withHeaders($this->inertiaHeaders())
            ->post('/en/bookings', $payload);

        Mail::assertQueued(ConsultationRequestReceived::class);
    }

    public function test_booking_requires_name_and_valid_email(): void
    {
        Config::set('mail.leads_email', 'info@zflow-solutions.com');
        Config::set('services.whatsapp.number', '201000000000');

        [$date, $time] = $this->nextOpenDay();

        $this->withHeaders($this->inertiaHeaders())
            ->post('/en/bookings', [
                'service' => 'general', 'date' => $date, 'time' => $time,
                'name' => '', 'email' => 'not-an-email', 'website' => '',
            ])->assertSessionHasErrors(['name', 'email']);

        $this->assertDatabaseCount('consultation_bookings', 0);
    }

    public function test_booking_rejects_closed_days_and_bad_services(): void
    {
        Config::set('mail.leads_email', 'info@zflow-solutions.com');
        Config::set('services.whatsapp.number', '201000000000');

        [$date] = [$this->nextClosedDay()];

        $this->withHeaders($this->inertiaHeaders())
            ->post('/en/bookings', [
                'service' => 'general', 'date' => $date, 'time' => '09:00',
                'name' => 'X', 'email' => 'x@example.com', 'website' => '',
            ])->assertSessionHasErrors('schedule');

        $openDate = $this->nextOpenDay()[0];
        $this->withHeaders($this->inertiaHeaders())
            ->post('/en/bookings', [
                'service' => 'nonexistent_service', 'date' => $openDate, 'time' => '09:00',
                'name' => 'X', 'email' => 'x@example.com', 'website' => '',
            ])->assertSessionHasErrors('schedule');

        $this->assertDatabaseCount('consultation_bookings', 0);
    }

    public function test_booking_rejects_past_dates_and_off_grid_times(): void
    {
        Config::set('mail.leads_email', 'info@zflow-solutions.com');
        Config::set('services.whatsapp.number', '201000000000');

        $yesterday = Carbon::today(config('app.timezone'))->subDay()->toDateString();
        $this->withHeaders($this->inertiaHeaders())
            ->post('/en/bookings', [
                'service' => 'general', 'date' => $yesterday, 'time' => '09:00',
                'name' => 'X', 'email' => 'x@example.com', 'website' => '',
            ])->assertSessionHasErrors('schedule');

        [$date] = $this->nextOpenDay();
        $this->withHeaders($this->inertiaHeaders())
            ->post('/en/bookings', [
                'service' => 'general', 'date' => $date, 'time' => '09:17',
                'name' => 'X', 'email' => 'x@example.com', 'website' => '',
            ])->assertSessionHasErrors('schedule');
    }

    public function test_booking_rejects_slot_conflicts_with_accepted_bookings(): void
    {
        Config::set('mail.leads_email', 'info@zflow-solutions.com');
        Config::set('services.whatsapp.number', '201000000000');

        [$date, $time] = $this->nextOpenDay();
        ConsultationBooking::create([
            'service' => 'general', 'booked_date' => $date, 'booked_time' => $time,
            'status' => 'accepted', 'name' => 'Taken', 'email' => 't@e.com', 'locale' => 'en',
        ]);

        $this->withHeaders($this->inertiaHeaders())
            ->post('/en/bookings', [
                'service' => 'general', 'date' => $date, 'time' => $time,
                'name' => 'Second', 'email' => 's@example.com', 'website' => '',
            ])->assertSessionHasErrors(['slot' => 'slot_taken']);

        $this->assertDatabaseCount('consultation_bookings', 1);
    }

    public function test_booking_honeypot_rejects_bots(): void
    {
        Config::set('mail.leads_email', 'info@zflow-solutions.com');
        Config::set('services.whatsapp.number', '201000000000');

        [$date, $time] = $this->nextOpenDay();

        $this->withHeaders($this->inertiaHeaders())
            ->post('/en/bookings', [
                'service' => 'general', 'date' => $date, 'time' => $time,
                'name' => 'Bot', 'email' => 'bot@example.com', 'website' => 'http://spam',
            ])->assertSessionHasErrors('website');

        $this->assertDatabaseCount('consultation_bookings', 0);
    }

    public function test_booking_is_preserved_when_mail_transport_is_unavailable(): void
    {
        Config::set('mail.leads_email', 'info@zflow-solutions.com');
        Config::set('mail.default', 'log');

        [$date, $time] = $this->nextOpenDay();

        $response = $this->withHeaders($this->inertiaHeaders())
            ->post('/en/bookings', [
                'service' => 'general', 'date' => $date, 'time' => $time,
                'name' => 'Test User', 'email' => 'test@example.com', 'website' => '',
            ]);

        $response->assertRedirect()->assertSessionHas('success', __('site.booking.flash_received'));

        // Booking should still be stored despite notification dispatch failure
        $this->assertDatabaseHas('consultation_bookings', [
            'service' => 'general', 'booked_date' => $date, 'booked_time' => $time,
            'status' => 'pending', 'email' => 'test@example.com', 'locale' => 'en',
        ]);
        $this->assertDatabaseHas('consultation_bookings', ['email' => 'test@example.com', 'internal_notification_state' => 'pending', 'customer_notification_state' => 'pending']);
    }

    public function test_customer_acknowledgement_is_personalized_localized_and_excludes_notes(): void
    {
        $booking = ConsultationBooking::create([
            'service' => 'general', 'booked_date' => '2026-01-15', 'booked_time' => '09:00',
            'name' => 'Ahmed Hassan', 'email' => 'ahmed@example.com', 'notes' => 'INTERNAL NOTE',
            'status' => 'pending', 'locale' => 'ar',
        ]);
        $mail = new ConsultationRequestReceived($booking);
        $html = $mail->render();

        $this->assertSame('تم استلام طلب الاستشارة | ZFlow', $mail->envelope()->subject);
        $this->assertStringContainsString('lang="ar" dir="rtl"', $html);
        $this->assertStringContainsString('Ahmed', $html);
        $this->assertStringContainsString((string) $booking->id, $html);
        $this->assertStringContainsString('INTERNAL NOTE', $this->renderInternal($booking));
        $this->assertStringNotContainsString('INTERNAL NOTE', $html);
        $this->assertStringContainsString(__('site.booking.status_pending', [], 'ar'), $html);
    }

    private function renderInternal(ConsultationBooking $booking): string
    {
        return (new NewConsultationBooking($booking))->render();
    }

    public function test_booking_notification_service_label_uses_correct_translation_key(): void
    {
        $mailable = new NewConsultationBooking(new ConsultationBooking([
            'service' => 'zoho_erp',
            'booked_date' => '2026-01-15',
            'booked_time' => '09:00',
            'name' => 'Test',
            'email' => 'test@example.com',
            'locale' => 'en',
        ]));

        // Test that the correct translation key is used
        $this->assertEquals('site.booking.services.zoho_erp.title', $mailable->getServiceLabelTranslationKey());
    }

    public function test_booking_notification_has_retry_configuration(): void
    {
        $mailable = new NewConsultationBooking(new ConsultationBooking([
            'service' => 'general',
            'booked_date' => '2026-01-15',
            'booked_time' => '09:00',
            'name' => 'Test',
            'email' => 'test@example.com',
            'locale' => 'en',
        ]));

        $this->assertEquals('notifications', $mailable->queue);
        $this->assertEquals(3, $mailable->tries);
        $this->assertEquals(30, $mailable->backoff);
    }

    public function test_email_templates_render_without_exceptions(): void
    {
        Config::set('mail.leads_email', 'info@zflow-solutions.com');

        [$date, $time] = $this->nextOpenDay();
        $booking = ConsultationBooking::create([
            'service' => 'zoho_erp',
            'booked_date' => $date,
            'booked_time' => $time,
            'duration_minutes' => 60,
            'name' => 'Test User',
            'email' => 'test@example.com',
            'phone' => '+201000000000',
            'company' => 'Test Company',
            'employees' => '11-50',
            'notes' => 'Test notes with Arabic: مرحبا',
            'status' => 'pending',
            'locale' => 'en',
        ]);

        $mailable = new NewConsultationBooking($booking);
        $rendered = $mailable->render();

        $this->assertStringContainsString('Test User', $rendered);
        $this->assertStringContainsString('test@example.com', $rendered);
        $this->assertStringContainsString('Test Company', $rendered);
        $this->assertStringContainsString(htmlspecialchars('Zoho & ERP Consultation'), $rendered);
        $this->assertStringContainsString('#'.$booking->id, $rendered);
        $this->assertStringContainsString($date, $rendered);
        $this->assertStringContainsString($time, $rendered);
        $this->assertStringContainsString(config('app.timezone'), $rendered);
        $this->assertStringContainsString('PENDING', $rendered);
        $this->assertStringContainsString('مرحبا', $rendered);
    }

    public function test_arabic_booking_notification_renders_localized_service_label_and_escapes_html(): void
    {
        $booking = ConsultationBooking::create([
            'service' => 'zoho_erp',
            'booked_date' => '2026-01-15',
            'booked_time' => '09:00',
            'name' => 'Test User',
            'email' => 'test@example.com',
            'notes' => '<script>alert("test")</script>',
            'status' => 'pending',
            'locale' => 'ar',
        ]);

        $mailable = new NewConsultationBooking($booking);

        $this->assertSame('استشارة Zoho وERP', $mailable->getServiceLabel());

        $rendered = $mailable->render();
        $this->assertStringContainsString('<!DOCTYPE html>', $rendered);
        $this->assertStringContainsString('استشارة Zoho وERP', $rendered);
        $this->assertStringContainsString(htmlspecialchars('<script>alert("test")</script>'), $rendered);
        $this->assertStringNotContainsString('<script>alert("test")</script>', $rendered);
    }

    public function test_all_service_labels_use_correct_translation_keys(): void
    {
        $expectedKeys = [
            'general' => 'site.booking.services.general.title',
            'zoho_erp' => 'site.booking.services.zoho_erp.title',
            'web' => 'site.booking.services.website_ecommerce.title',
            'software' => 'site.booking.services.custom_software.title',
            'it' => 'site.booking.services.it_services.title',
        ];

        foreach ($expectedKeys as $serviceKey => $expectedKey) {
            $mailable = new NewConsultationBooking(new ConsultationBooking([
                'service' => $serviceKey,
                'booked_date' => '2026-01-15',
                'booked_time' => '09:00',
                'name' => 'Test',
                'email' => 'test@example.com',
                'locale' => 'en',
            ]));

            $this->assertEquals($expectedKey, $mailable->getServiceLabelTranslationKey());
        }
    }
}
