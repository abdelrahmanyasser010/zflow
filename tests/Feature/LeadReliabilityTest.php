<?php

namespace Tests\Feature;

use App\Mail\ConsultationRequestReceived;
use App\Mail\NewConsultationBooking;
use App\Mail\NewContactInquiry;
use App\Models\ContactInquiry;
use App\Models\NewsletterSubscriber;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Mail\Events\MessageSending;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use RuntimeException;
use Tests\TestCase;

class LeadReliabilityTest extends TestCase
{
    use RefreshDatabase;

    private array $contact = ['type' => 'inquiry', 'name' => 'Sample', 'email' => 'Sample@example.test'];

    private array $booking = ['service' => 'general', 'date' => '2030-01-07', 'time' => '09:00', 'name' => 'Sample', 'email' => 'Sample@example.test'];

    protected function setUp(): void
    {
        parent::setUp();
        config(['mail.leads_email' => 'leads@example.test', 'services.whatsapp.number' => null, 'mail.default' => 'array']);
        $this->travelTo(now()->setDate(2030, 1, 6)->startOfDay());
    }

    public function test_contact_replay_is_ignored_but_new_content_and_later_requests_are_allowed(): void
    {
        Mail::fake();
        $this->post('/en/contact', $this->contact + ['status' => 'closed'])->assertSessionHas('success');
        $this->post('/en/contact', array_replace($this->contact, ['email' => 'sample@example.test', 'phone' => '']))->assertSessionHas('success');
        $this->assertDatabaseCount('contact_inquiries', 1);
        $this->assertDatabaseHas('contact_inquiries', ['status' => 'new', 'notification_state' => 'queued']);
        $this->post('/en/contact', $this->contact + ['message' => 'New question'])->assertSessionHas('success');
        $this->travel(11)->minutes();
        $this->post('/en/contact', $this->contact)->assertSessionHas('success');
        Mail::assertQueued(NewContactInquiry::class, 3);
        $this->assertDatabaseCount('contact_inquiries', 3);
    }

    public function test_booking_replay_cannot_reveal_previous_details_or_override_status(): void
    {
        Mail::fake();
        $this->post('/en/bookings', $this->booking + ['status' => 'accepted'])->assertSessionHas('success');
        config(['services.whatsapp.number' => '201000000000']);
        $this->post('/ar/bookings', array_replace($this->booking, ['name' => 'Different', 'email' => 'sample@example.test']))
            ->assertSessionHas('success')->assertHeaderMissing('X-Inertia-Location');
        $this->assertDatabaseCount('consultation_bookings', 1);
        $this->assertDatabaseHas('consultation_bookings', ['name' => 'Sample', 'status' => 'pending']);
        Mail::assertQueuedCount(2);
        Mail::assertQueued(NewConsultationBooking::class, 1);
        Mail::assertQueued(ConsultationRequestReceived::class, 1);
    }

    public function test_lead_time_spans_midnight_in_the_application_timezone(): void
    {
        config(['app.timezone' => 'Africa/Cairo', 'booking.lead_hours' => 12]);
        $this->travelTo(Carbon::parse('2030-01-06 22:30', 'Africa/Cairo'));
        $this->post('/en/bookings', $this->booking)->assertSessionHasErrors('schedule');
        $slots = $this->getJson('/en/bookings/availability')->json('slots.2030-01-07');
        $this->assertSame('11:00', $slots[0]);
    }

    public function test_parent_commit_controls_dispatch_and_rollback_discards_booking(): void
    {
        Mail::fake();
        DB::beginTransaction();
        $this->post('/en/bookings', $this->booking)->assertSessionHas('success');
        Mail::assertNothingQueued();
        DB::rollBack();
        $this->assertDatabaseCount('consultation_bookings', 0);
        DB::beginTransaction();
        $this->post('/en/contact', $this->contact)->assertSessionHas('success');
        Mail::assertNothingQueued();
        DB::commit();
        Mail::assertQueuedCount(1);
        Mail::assertQueued(NewContactInquiry::class);
    }

    public function test_queue_outage_is_recoverable_without_repeating_the_submission(): void
    {
        Log::spy();
        $fake = Mail::fake();
        Mail::shouldReceive('to->queue')->once()->andThrow(new RuntimeException('private@example.test'));
        $this->post('/en/contact', $this->contact)->assertSessionHas('success');
        $this->assertDatabaseHas('contact_inquiries', ['notification_state' => 'pending', 'dispatch_attempts' => 1]);
        Log::shouldHaveReceived('error')->with('Lead queue dispatch failed', ['type' => 'contact_inquiries', 'id' => ContactInquiry::first()->id])->once();
        Mail::swap($fake);
        $this->artisan('leads:recover')->assertSuccessful();
        $this->artisan('leads:recover')->assertSuccessful();
        Mail::assertQueuedCount(1);
        $this->assertDatabaseCount('contact_inquiries', 1);
        $this->assertDatabaseHas('contact_inquiries', ['notification_state' => 'queued', 'dispatch_attempts' => 2]);
    }

    public function test_log_mailers_and_missing_recipients_leave_recoverable_work(): void
    {
        Mail::fake();
        config(['mail.default' => 'failover']);
        $this->post('/en/contact', $this->contact)->assertSessionHas('success');
        config(['mail.default' => 'array', 'mail.leads_email' => null]);
        $this->post('/en/bookings', $this->booking)->assertSessionHas('success');
        Mail::assertNotQueued(NewContactInquiry::class);
        Mail::assertNotQueued(NewConsultationBooking::class);
        Mail::assertQueued(ConsultationRequestReceived::class, 1);
        config(['mail.leads_email' => 'leads@example.test']);
        $this->artisan('leads:recover --status')->assertSuccessful();
        Mail::assertQueuedCount(1);
        $this->artisan('leads:recover')->assertSuccessful();
        Mail::assertQueuedCount(3);
    }

    public function test_worker_retries_and_records_encrypted_failed_job_using_only_local_fakes(): void
    {
        $this->assertSame(':memory:', DB::connection()->getDatabaseName());
        config(['queue.default' => 'database', 'queue.connections.database.connection' => 'sqlite', 'queue.failed.driver' => 'database-uuids', 'queue.failed.database' => 'sqlite']);
        $fail = true;
        Event::listen(MessageSending::class, function () use (&$fail) {
            if ($fail) {
                throw new RuntimeException('private@example.test');
            }
        });
        $this->post('/en/contact', $this->contact)->assertSessionHas('success');
        $job = DB::table('jobs')->sole();
        $this->assertSame('notifications', $job->queue);
        $this->assertStringNotContainsString('leads@example.test', $job->payload);
        $work = fn () => Artisan::call('queue:work', ['connection' => 'database', '--queue' => 'notifications', '--once' => true, '--sleep' => 0, '--tries' => 3, '--timeout' => 0]);
        for ($attempt = 1; $attempt <= 3; $attempt++) {
            DB::table('jobs')->update(['available_at' => now()->timestamp]);
            $work();
            if ($attempt < 3) {
                $this->assertSame($attempt, DB::table('jobs')->value('attempts'));
                $this->assertGreaterThan(now()->timestamp, DB::table('jobs')->value('available_at'));
            }
        }
        $failed = DB::table('failed_jobs')->sole();
        $this->assertStringNotContainsString('private@example.test', $failed->exception);
        $this->assertSame('failed', ContactInquiry::sole()->notification_state);
        $fail = false;
        Artisan::call('queue:retry', ['id' => [$failed->uuid]]);
        $work();
        $this->assertDatabaseCount('failed_jobs', 0);
        $this->assertSame('sent', ContactInquiry::sole()->notification_state);
    }

    public function test_exhausted_dispatch_requires_explicit_recovery(): void
    {
        $fake = Mail::fake();
        Mail::shouldReceive('to->queue')->times(6)->andThrow(new RuntimeException('Queue unavailable'));
        $this->post('/en/bookings', $this->booking)->assertSessionHas('success');
        for ($i = 0; $i < 2; $i++) {
            $this->artisan('leads:recover')->assertSuccessful();
        }
        $this->assertDatabaseHas('consultation_bookings', [
            'internal_notification_state' => 'blocked',
            'internal_dispatch_attempts' => 3,
            'customer_notification_state' => 'blocked',
            'customer_dispatch_attempts' => 3,
        ]);
        Mail::swap($fake);
        $this->artisan('leads:recover --retry-blocked')->assertSuccessful();
        Mail::assertQueuedCount(2);
        $this->assertDatabaseCount('consultation_bookings', 1);
    }

    public function test_unrelated_constraint_failure_cannot_report_a_successful_inquiry(): void
    {
        Mail::fake();
        DB::statement('CREATE UNIQUE INDEX test_only_email ON contact_inquiries (email)');
        $this->post('/ar/contact', $this->contact)->assertSessionHas('success');
        $this->post('/ar/contact', $this->contact + ['message' => 'Another request'])
            ->assertSessionHasErrors(['submission' => __('site.submission_error', [], 'ar')]);
        Mail::assertQueuedCount(1);
    }

    public function test_arabic_validation_and_header_rejection(): void
    {
        $this->post('/ar/contact', ['type' => 'inquiry', 'name' => "Test\nHeader", 'email' => 'invalid'])
            ->assertSessionHasErrors(['name', 'email' => 'يرجى إدخال بريد إلكتروني صالح.']);
        $this->assertDatabaseCount('contact_inquiries', 0);
    }

    public function test_newsletter_normalizes_new_addresses_and_respects_legacy_case(): void
    {
        Mail::fake();
        NewsletterSubscriber::create(['email' => 'Old@example.test', 'locale' => 'en']);
        foreach (['old@example.test', ' NEW@example.test ', 'new@example.test'] as $email) {
            $this->post('/ar/newsletter', compact('email'))->assertSessionHas('success');
        }
        $this->assertDatabaseCount('newsletter_subscribers', 2);
        $this->assertDatabaseHas('newsletter_subscribers', ['email' => 'new@example.test', 'locale' => 'ar']);
        Mail::assertNothingQueued();
        Mail::assertNothingSent();
    }

    public function test_newsletter_validation_honeypot_and_throttle(): void
    {
        $this->post('/ar/newsletter', ['email' => 'invalid'])->assertSessionHasErrors('email');
        $this->post('/en/newsletter', ['email' => 'x@example.test', 'website' => 'spam'])->assertSessionHasErrors('website');
        for ($i = 0; $i < 3; $i++) {
            $this->post('/en/newsletter', [])->assertSessionHasErrors('email');
        }
        $this->post('/en/newsletter', ['email' => 'x@example.test'])->assertStatus(429);
        $this->assertDatabaseCount('newsletter_subscribers', 0);
    }

    public function test_newsletter_database_failure_returns_safe_localized_error(): void
    {
        DB::statement("CREATE TRIGGER simulate_failure BEFORE INSERT ON newsletter_subscribers BEGIN SELECT RAISE(ABORT, 'private failure'); END");
        $this->post('/ar/newsletter', ['email' => 'secret@example.test'])->assertSessionHasErrors(['email' => __('site.submission_error', [], 'ar')]);
        $this->assertDatabaseCount('newsletter_subscribers', 0);
    }
}
