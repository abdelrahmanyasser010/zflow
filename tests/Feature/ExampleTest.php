<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_root_redirects_to_detected_locale(): void
    {
        $this->get('/')->assertRedirect('/en');
        $this->withHeader('Accept-Language', 'ar')->get('/')->assertRedirect('/ar');
    }

    public function test_english_home_page_shares_english_translations(): void
    {
        $this->get('/en')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('Home')
            ->where('locale', 'en')
            ->where('dir', 'ltr')
            ->where('t.nav.home', 'Home')
            ->etc()
        );
    }

    public function test_arabic_home_page_shares_arabic_translations(): void
    {
        $this->get('/ar')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('Home')
            ->where('locale', 'ar')
            ->where('dir', 'rtl')
            ->where('t.nav.home', 'الرئيسية')
            ->etc()
        );
    }

    public function test_solutions_and_zoho_pages_render_in_both_locales(): void
    {
        $this->get('/en/solutions')->assertOk()->assertInertia(fn (Assert $page) => $page->component('Solutions')->etc());
        $this->get('/en/zoho')->assertOk()->assertInertia(fn (Assert $page) => $page->component('Zoho')->etc());
        $this->get('/ar/solutions')->assertOk();
        $this->get('/ar/zoho')->assertOk();
    }

    public function test_sitemap_lists_all_pages_in_both_locales(): void
    {
        $response = $this->get('/sitemap.xml');
        $response->assertOk()->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
        foreach (['/services', '/solutions', '/zoho', '/about', '/resources', '/contact'] as $path) {
            $response->assertSee('/en'.$path, false)->assertSee('/ar'.$path, false);
        }
    }
}
