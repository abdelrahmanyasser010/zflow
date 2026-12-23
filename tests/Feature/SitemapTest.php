<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Config;
use Tests\TestCase;

class SitemapTest extends TestCase
{
    public function test_sitemap_lists_published_product_pages_from_configuration(): void
    {
        Config::set('products.detail_pages', ['crm']);

        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $response->assertSee('/en/zoho/crm', false);
        $response->assertSee('/ar/zoho/crm', false);
        $response->assertDontSee('/en/zoho/books', false);
        $response->assertDontSee('/ar/zoho/creator', false);
    }

    public function test_sitemap_matches_the_shipped_product_configuration(): void
    {
        $response = $this->get('/sitemap.xml');

        foreach (config('products.detail_pages') as $slug) {
            $response->assertSee('/en/zoho/'.$slug, false);
            $response->assertSee('/ar/zoho/'.$slug, false);
        }
    }

    public function test_sitemap_keeps_hreflang_alternates_for_every_entry(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertSee('hreflang="en"', false);
        $response->assertSee('hreflang="ar"', false);
        $response->assertSee('hreflang="x-default"', false);

        foreach (config('products.detail_pages') as $slug) {
            $response->assertSee('<loc>'.url('/en/zoho/'.$slug).'</loc>', false);
            $response->assertSee('href="'.url('/ar/zoho/'.$slug).'"', false);
        }
    }
}
