<?php

namespace Tests\Feature;

use App\Mail\NewContactInquiry;
use App\Models\ContactInquiry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Testing\Fakes\MailFake;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ContactTest extends TestCase
{
    use RefreshDatabase;

    public function test_valid_contact_inquiry_is_stored(): void
    {
        Config::set('mail.leads_email', 'info@zflow-solutions.com');

        $this->post('/en/contact', [
            'type' => 'inquiry',
            'name' => 'Ahmed Hassan',
            'email' => 'ahmed@example.com',
            'phone' => '+201000000000',
            'company' => 'ACME',
            'service' => 'zoho_implementation',
            'message' => 'We need help with Zoho CRM setup.',
            'website' => '',
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('contact_inquiries', [
            'type' => 'inquiry',
            'name' => 'Ahmed Hassan',
            'email' => 'ahmed@example.com',
            'service' => 'zoho_implementation',
            'status' => 'new',
            'locale' => 'en',
        ]);
        $this->assertDatabaseCount('consultation_bookings', 0);
    }

    public function test_contact_page_exposes_the_shared_booking_workflow_in_both_locales(): void
    {
        $this->get('/en/contact')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('Contact')
            ->where('t.nav.cta', 'Book a Consultation')
            ->where('booking.services.0.key', 'zoho_erp')
            ->where('booking.services.1.key', 'ai_automation')
            ->where('booking.services.6.key', 'general')
        );

        $this->get('/ar/contact')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('Contact')
            ->where('t.nav.cta', 'احجز استشارة')
            ->where('booking.services.0.key', 'zoho_erp')
        );
    }

    public function test_discovery_call_inquiry_requires_preferred_time(): void
    {
        Config::set('mail.leads_email', 'info@zflow-solutions.com');

        $this->post('/en/contact', [
            'type' => 'discovery_call',
            'name' => 'Ahmed Hassan',
            'email' => 'ahmed@example.com',
            'website' => '',
        ])->assertSessionHasErrors('preferred_time');

        $this->assertDatabaseCount('contact_inquiries', 0);
    }

    public function test_contact_inquiry_requires_name_and_valid_email(): void
    {
        Config::set('mail.leads_email', 'info@zflow-solutions.com');

        $this->post('/en/contact', [
            'type' => 'inquiry',
            'name' => '',
            'email' => 'not-an-email',
            'website' => '',
        ])->assertSessionHasErrors(['name', 'email']);

        $this->assertDatabaseCount('contact_inquiries', 0);
    }

    public function test_contact_inquiry_honeypot_rejects_bots(): void
    {
        Config::set('mail.leads_email', 'info@zflow-solutions.com');

        $this->post('/en/contact', [
            'type' => 'inquiry',
            'name' => 'Bot',
            'email' => 'bot@example.com',
            'website' => 'http://spam',
        ])->assertSessionHasErrors('website');

        $this->assertDatabaseCount('contact_inquiries', 0);
    }

    public function test_valid_inquiry_queues_notification_when_recipient_configured(): void
    {
        Mail::fake();

        $fake = Mail::getFacadeRoot();
        $this->assertInstanceOf(MailFake::class, $fake);

        Config::set('mail.leads_email', 'info@zflow-solutions.com');

        $this->post('/en/contact', [
            'type' => 'inquiry',
            'name' => 'Ahmed Hassan',
            'email' => 'ahmed@example.com',
            'phone' => '+201000000000',
            'company' => 'ACME',
            'service' => 'zoho_implementation',
            'message' => 'We need help with Zoho CRM setup.',
            'website' => '',
        ])->assertSessionHas('success');

        $fakeAfter = Mail::getFacadeRoot();
        $this->assertSame($fake, $fakeAfter);

        $queued = $fakeAfter->queued(NewContactInquiry::class);
        $this->assertGreaterThan(0, $queued->count(), 'Expected mail to be queued. Count: '.$queued->count());

        $firstMailable = $queued->first();
        $this->assertEquals('ahmed@example.com', $firstMailable->inquiry->email);
        $this->assertEquals('Ahmed Hassan', $firstMailable->inquiry->name);
        $this->assertEquals('inquiry', $firstMailable->inquiry->type);
        // Status is null at queue time (database default 'new' applied after commit)
        $this->assertNull($firstMailable->inquiry->status);
    }

    public function test_discovery_call_queues_notification_with_preferred_time(): void
    {
        Mail::fake();
        Config::set('mail.leads_email', 'info@zflow-solutions.com');

        $preferredTime = now()->addDays(2)->format('Y-m-d\TH:i');

        $this->post('/en/contact', [
            'type' => 'discovery_call',
            'name' => 'Ahmed Hassan',
            'email' => 'ahmed@example.com',
            'preferred_time' => $preferredTime,
            'website' => '',
        ])->assertSessionHas('success');

        $fakeAfter = Mail::getFacadeRoot();
        $queued = $fakeAfter->queued(NewContactInquiry::class);
        $this->assertGreaterThan(0, $queued->count());

        $firstMailable = $queued->first();
        $this->assertEquals('discovery_call', $firstMailable->inquiry->type);
        $this->assertEquals(now()->parse($preferredTime)->format('Y-m-d H:i'), $firstMailable->inquiry->preferred_time->format('Y-m-d H:i'));
    }

    public function test_inquiry_does_not_queue_notification_when_recipient_missing(): void
    {
        Mail::fake();
        Config::set('mail.leads_email', null);

        $this->post('/en/contact', [
            'type' => 'inquiry',
            'name' => 'Test User',
            'email' => 'test@example.com',
            'website' => '',
        ])->assertSessionHas('success');

        $fakeAfter = Mail::getFacadeRoot();
        $this->assertFalse($fakeAfter->hasQueued(NewContactInquiry::class));
    }

    public function test_inquiry_stored_even_when_notification_dispatch_fails(): void
    {
        Mail::fake();
        Mail::shouldReceive('to->queue')
            ->once()
            ->andThrow(new \RuntimeException('SMTP connection failed'));

        Config::set('mail.leads_email', 'info@zflow-solutions.com');

        $this->post('/en/contact', [
            'type' => 'inquiry',
            'name' => 'Test User',
            'email' => 'test@example.com',
            'website' => '',
        ])->assertSessionHas('success');

        // Inquiry should still be stored despite notification dispatch failure
        $this->assertDatabaseHas('contact_inquiries', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'status' => 'new',
            'locale' => 'en',
        ]);
    }

    public function test_arabic_locale_inquiry_stored_with_correct_locale(): void
    {
        Mail::fake();
        Config::set('mail.leads_email', 'info@zflow-solutions.com');

        $this->post('/ar/contact', [
            'type' => 'inquiry',
            'name' => 'أحمد حسن',
            'email' => 'ahmed@example.com',
            'website' => '',
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('contact_inquiries', [
            'name' => 'أحمد حسن',
            'email' => 'ahmed@example.com',
            'locale' => 'ar',
        ]);

        $fakeAfter = Mail::getFacadeRoot();
        $queued = $fakeAfter->queued(NewContactInquiry::class);
        $this->assertGreaterThan(0, $queued->count());
        $this->assertEquals('ar', $queued->first()->inquiry->locale);
    }

    public function test_inquiry_notification_has_retry_configuration(): void
    {
        $mailable = new NewContactInquiry(new ContactInquiry([
            'type' => 'inquiry',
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

        $inquiry = ContactInquiry::create([
            'type' => 'inquiry',
            'name' => 'Test User',
            'email' => 'test@example.com',
            'phone' => '+201000000000',
            'company' => 'Test Company',
            'service' => 'zoho_implementation',
            'message' => 'Test message with Arabic: مرحبا',
            'locale' => 'en',
        ]);

        $mailable = new NewContactInquiry($inquiry);
        $rendered = $mailable->render();

        $this->assertStringContainsString('Test User', $rendered);
        $this->assertStringContainsString('test@example.com', $rendered);
        $this->assertStringContainsString('Test Company', $rendered);
        $this->assertStringContainsString('مرحبا', $rendered);
    }
}
