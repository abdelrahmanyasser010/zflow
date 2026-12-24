<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_sitemap_pages_have_localized_metadata_before_javascript(): void
    {
        $map = simplexml_load_string($this->get('/sitemap.xml')->assertOk()->getContent());
        $titles = $descriptions = [];
        foreach ($map->url as $entry) {
            $url = (string) $entry->loc;
            $path = parse_url($url, PHP_URL_PATH);
            $locale = substr($path, 1, 2);
            $response = $this->get($path)->assertOk()
                ->assertHeader('X-Content-Type-Options', 'nosniff')
                ->assertHeader('Content-Security-Policy', "base-uri 'self'; object-src 'none'; frame-ancestors 'none'")
                ->assertHeader('X-Frame-Options', 'DENY')
                ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
            $head = explode('</head>', $response->getContent())[0];
            $seo = $response->viewData('page')['props']['seo'];
            $this->assertStringContainsString('lang="'.$locale.'" dir="'.($locale === 'ar' ? 'rtl' : 'ltr').'"', $head);
            $this->assertSame(1, substr_count($head, '<title'));
            $this->assertSame(1, substr_count($head, 'name="description"'));
            $this->assertSame(1, substr_count($head, 'rel="canonical"'));
            $this->assertStringContainsString('rel="canonical" href="'.$url.'"', $head);
            foreach (['en', 'ar'] as $lang) {
                $this->assertStringContainsString('hreflang="'.$lang.'" href="'.url('/'.$lang.substr($path, 3)).'"', $head);
            }
            foreach (['title', 'description'] as $field) {
                $this->assertNotEmpty($seo[$field]);
                $this->assertStringContainsString('property="og:'.$field.'" content="'.e($seo[$field]).'"', $head);
            }
            $this->assertStringContainsString('name="robots" content="index,follow"', $head);
            $this->assertStringNotContainsString('og:image', $head);
            $titles[] = $seo['title'];
            $descriptions[] = $seo['description'];
        }
        $this->assertGreaterThanOrEqual(60, count($titles));
        $this->assertSame(count($titles), count(array_unique($titles)));
        $this->assertSame(count($titles), count(array_unique($descriptions)));
    }

    public function test_arabic_search_terms_are_exposed_in_localized_page_metadata(): void
    {
        $keywords = [
            '/ar' => 'شركة برمجة وحلول زوهو Zoho في مصر والسعودية والإمارات',
            '/ar/zoho' => 'شريكك في تطبيق زوهو Zoho',
            '/ar/zoho/books' => 'زوهو بوكس Zoho Books: برنامج محاسبة وفوترة للشركات',
            '/ar/services/mobile-development' => 'شركة برمجة تطبيقات الجوال أندرويد وiOS',
            '/ar/services/ai-automation' => 'أتمتة الأعمال بالذكاء الاصطناعي للشركات',
        ];

        foreach ($keywords as $path => $keyword) {
            $response = $this->get($path)->assertOk();
            $seo = $response->viewData('page')['props']['seo'];
            $head = explode('</head>', $response->getContent())[0];

            $this->assertStringContainsString($keyword, $seo['title']);
            $this->assertStringContainsString(e($keyword), $head);
            $this->assertSame('index,follow', $seo['robots']);
        }
    }

    public function test_ai_discovery_files_reference_published_pages(): void
    {
        $robots = file_get_contents(public_path('robots.txt'));
        $llms = file_get_contents(public_path('llms.txt'));

        $this->assertStringContainsString("User-agent: *\nDisallow:", $robots);
        $this->assertStringContainsString('Sitemap: https://zflow-solutions.com/sitemap.xml', $robots);
        $this->assertStringStartsWith('# ZFlow Solutions', $llms);
        $this->assertStringContainsString('## العربية', $llms);

        preg_match_all('~\(https://zflow-solutions\.com(/[^)]+)\)~', $llms, $matches);
        $paths = $matches[1];
        $map = simplexml_load_string($this->get('/sitemap.xml')->assertOk()->getContent());
        $published = [];
        foreach ($map->url as $entry) {
            $published[] = parse_url((string) $entry->loc, PHP_URL_PATH);
        }

        foreach ($paths as $path) {
            $this->assertTrue($path === '/sitemap.xml' || in_array($path, $published, true), $path);
        }
        foreach (['en', 'ar'] as $locale) {
            foreach (['', '/zoho', '/zoho/books', '/services/mobile-development', '/services/ai-automation', '/contact'] as $path) {
                $this->assertContains('/'.$locale.$path, $paths);
            }
        }
    }

    public function test_public_discovery_schema_and_javascript_free_summary_are_localized(): void
    {
        foreach (['en', 'ar'] as $locale) {
            foreach (['', '/zoho', '/zoho/books', '/services/mobile-development', '/services/ai-automation'] as $path) {
                $response = $this->get('/'.$locale.$path)->assertOk();
                $seo = $response->viewData('page')['props']['seo'];
                $schema = $seo['schema'];
                $org = $schema['provider'] ?? $schema['publisher'];

                $this->assertSame('Organization', $org['@type']);
                $this->assertSame(rtrim(url('/'), '/').'/#organization', $org['@id']);
                $this->assertSame('ZFlow Solutions', $org['name']);
                $this->assertSame(['Egypt', 'Saudi Arabia', 'United Arab Emirates'], array_column($org['areaServed'], 'name'));

                if ($schema['@type'] === 'Service') {
                    $this->assertSame($org['areaServed'], $schema['areaServed']);
                }

                $html = $response->getContent();
                $this->assertStringContainsString('<noscript>', $html);
                $summary = explode('</noscript>', explode('<noscript>', $html, 2)[1], 2)[0];
                $this->assertStringContainsString(e($seo['title']), $summary);
                $this->assertStringContainsString(e($seo['description']), $summary);
                $this->assertStringContainsString('href="'.url('/'.$locale.'/contact').'"', $summary);

                if ($path === '/zoho/books') {
                    $faq = trans('site.products.pages.books.faq', [], $locale)[0];
                    $this->assertStringContainsString(e($faq['q']), $summary);
                    $this->assertStringContainsString(e($faq['a']), $summary);
                } elseif (str_starts_with($path, '/services/')) {
                    $content = $response->viewData('page')['props']['content'];
                    $this->assertStringContainsString(e($content['items'][0][0]), $summary);
                }
            }
        }
    }

    public function test_only_current_product_chapter_is_sent_and_private_paths_are_absent(): void
    {
        $this->assertArrayNotHasKey('products', $this->get('/en')->viewData('page')['props']['t']);
        foreach (config('products.detail_pages') as $slug) {
            $copy = $this->get('/ar/zoho/'.$slug)->viewData('page')['props']['t'];
            $this->assertSame([$slug], array_keys($copy['products']['pages']));
        }
        foreach (['/en/zoho/unknown', '/docs/portfolio-audit/', '/.local-portfolio/cnc-preview.html'] as $path) {
            $this->get($path)->assertNotFound()->assertHeader('X-Robots-Tag', 'noindex, nofollow');
        }
        $this->get('/up')->assertOk()->assertHeader('X-Robots-Tag', 'noindex, nofollow');
    }
}
