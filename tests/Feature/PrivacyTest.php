<?php

namespace Tests\Feature;

use App\Models\ContactInquiry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class PrivacyTest extends TestCase
{
    use RefreshDatabase;

    public function test_localized_policies_and_notices_exclude_lead_and_recipient_data(): void
    {
        config(['mail.leads_email' => 'internal@example.test']);
        ContactInquiry::create(['type' => 'inquiry', 'name' => 'Private sample', 'email' => 'private@example.test', 'message' => 'closed case details']);
        foreach (['en' => 'Privacy policy', 'ar' => 'سياسة الخصوصية'] as $locale => $title) {
            $response = $this->get("/$locale/privacy");
            $response->assertOk()->assertInertia(fn (Assert $page) => $page
                ->component('Privacy')
                ->where('locale', $locale)
                ->where('policy.title', $title)
                ->where('t.privacy.title', $title)
                ->has('policy.sections', 7)
                ->where('t.privacy.contact', fn ($value) => str_contains($value, $locale === 'en' ? 'WhatsApp' : 'واتساب'))
                ->where('t.privacy.booking', fn ($value) => str_contains($value, $locale === 'en' ? 'not confirmed' : 'غير مؤكد'))
                ->where('t.privacy.interest', fn ($value) => str_contains($value, $locale === 'en' ? 'No email' : 'لن تُرسل'))
            );
            foreach (['internal@example.test', 'private@example.test', 'closed case details', 'submission_hash', 'notification_state'] as $private) {
                $response->assertDontSee($private, false);
            }
        }
        $this->get('/fr/privacy')->assertNotFound();
        $this->get('/sitemap.xml')->assertSee('/en/privacy')->assertSee('/ar/privacy');
    }
}
