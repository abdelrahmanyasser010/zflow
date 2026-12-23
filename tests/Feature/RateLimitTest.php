<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RateLimitTest extends TestCase
{
    use RefreshDatabase;

    private function submitInquiry(int $index): void
    {
        $this->post('/en/contact', [
            'type' => 'inquiry',
            'name' => 'Lead '.$index,
            'email' => "lead{$index}@example.test",
        ])->assertStatus(302);
    }

    public function test_contact_form_has_its_own_rate_limit_bucket(): void
    {
        for ($i = 1; $i <= 5; $i++) {
            $this->submitInquiry($i);
        }

        $this->post('/en/contact', [
            'type' => 'inquiry',
            'name' => 'Lead 6',
            'email' => 'lead6@example.test',
        ])->assertStatus(429);
    }

    public function test_other_forms_are_not_blocked_by_contact_submissions(): void
    {
        for ($i = 1; $i <= 5; $i++) {
            $this->submitInquiry($i);
        }

        // The booking endpoint keeps its own bucket: the request reaches
        // validation (redirected back with errors) instead of being throttled.
        $this->post('/en/bookings', [])->assertStatus(302)->assertSessionHasErrors();

        $this->post('/en/newsletter', ['email' => 'lead@example.test'])->assertStatus(302);

        $this->get('/en/bookings/availability')->assertOk();
    }
}
