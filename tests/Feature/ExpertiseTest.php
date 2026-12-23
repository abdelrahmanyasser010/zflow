<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ExpertiseTest extends TestCase
{
    use RefreshDatabase;

    public function test_service_details_are_localized_with_approved_examples_and_metadata(): void
    {
        $map = $this->get('/sitemap.xml')->assertOk()->getContent();
        $mobile = ['gear', 'gear-captain', 'medskai', 'hogga', 'bub-book-your-beauty', 'muthamin', 'zone-services', 'my-fanni'];
        foreach (['ar', 'en'] as $lang) {
            $copy = require lang_path("$lang/expertise.php");
            foreach (['ai-automation' => 'ai', 'mobile-development' => 'mobile'] as $slug => $family) {
                $path = "/$lang/services/$slug";
                $this->assertStringContainsString('<loc>'.url($path).'</loc>', $map);
                $page = $this->get($path)->assertOk()->viewData('page');
                $this->assertSame('Service', $page['component']);
                $props = $page['props'];
                $this->assertSame($copy[$family], $props['content']);
                $this->assertCount(6, $props['content']['items']);
                $this->assertCount(3, $props['content']['steps']);
                $this->assertSame('Service', $props['seo']['schema']['@type']);
                $this->assertSame(url($path), $props['seo']['schema']['url']);
                $this->assertSame($family === 'mobile' ? $mobile : [], array_column($props['examples'], 'slug'));
                foreach ($props['examples'] as $card) {
                    $this->assertSame(__("projects.{$card['slug']}.summary", [], $lang), $card['summary']);
                    $this->assertArrayNotHasKey('gallery', $card);
                }
                foreach (['portfolio-audit', 'cnc-hiring', 'deliver-it', 'github.com', 'submission_hash'] as $private) {
                    $this->assertStringNotContainsString($private, strtolower(json_encode($props, JSON_THROW_ON_ERROR)));
                }
            }
            $this->get("/$lang/services/unknown")->assertNotFound();
            $this->get("/$lang/services/cnc-hiring")->assertNotFound();
        }
        $this->get('/fr/services/ai-automation')->assertNotFound();
    }

    public function test_new_inquiry_interests_use_existing_persistence_and_booking_contract(): void
    {
        Mail::fake();
        config(['mail.leads_email' => 'leads@example.test']);
        foreach (['ai-automation', 'mobile-development', 'analytics-bi', 'it-cloud'] as $interest) {
            $input = ['name' => 'Sample', 'email' => 'sample@example.test', 'type' => 'inquiry', 'service' => $interest];
            $this->post('/ar/contact', $input)->assertSessionHas('success');
            $this->assertDatabaseHas('contact_inquiries', ['service' => $interest, 'locale' => 'ar']);
        }
        $this->post('/ar/contact', $input)->assertSessionHas('success');
        $this->assertDatabaseCount('contact_inquiries', 4);
        Mail::assertQueuedCount(4);
        $this->assertSame([
            'zoho_erp' => 60,
            'ai_automation' => 60,
            'custom_software' => 60,
            'mobile_app' => 60,
            'website_ecommerce' => 60,
            'it_services' => 60,
            'general' => 30,
        ], array_column(config('booking.services'), 'duration', 'key'));
        $this->post('/en/bookings', ['service' => 'mobile-development', 'date' => now()->addDay()->toDateString(), 'time' => '09:00', 'name' => 'Sample', 'email' => 'sample@example.test'])->assertSessionHasErrors('service');
        $this->assertDatabaseCount('consultation_bookings', 0);
    }
}
