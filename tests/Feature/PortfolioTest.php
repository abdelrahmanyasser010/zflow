<?php

namespace Tests\Feature;

use App\Services\PortfolioCatalog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
    use RefreshDatabase;

    private const SLUGS = [
        'tog-pos', 'tog-local', 'tog-windows', 'gear', 'gear-captain', 'medskai', 'hogga',
        'bub-book-your-beauty', 'parcel-operations', 'a2-store', 'muthamin', 'zone-services',
        'my-fanni', 'edubridge', 'drralbayan', 'zdraft', 'fix365-kuwait', 'innobridge',
    ];

    public function test_each_locale_has_all_public_records_without_fallback_or_drafts(): void
    {
        $this->assertEqualsCanonicalizing(self::SLUGS, array_keys(config('portfolio.projects')));
        $allTitles = [];
        foreach (['en' => 'ltr', 'ar' => 'rtl'] as $locale => $dir) {
            $texts = require lang_path("$locale/projects.php");
            $this->assertEqualsCanonicalizing([...self::SLUGS, 'roadik'], array_keys($texts));
            $titles = $descriptions = [];
            foreach (self::SLUGS as $slug) {
                $text = $texts[$slug];
                foreach (['name', 'industry', 'platform', 'summary', 'title', 'description'] as $field) {
                    $this->assertNotEmpty($text[$field]);
                }
                if ($slug !== 'drralbayan') {
                    foreach (['overview', 'challenge', 'solution', 'features'] as $field) {
                        $this->assertNotEmpty($text[$field]);
                    }
                } else {
                    $this->assertSame([], $text['features']);
                }
                if ($locale === 'ar') {
                    $this->assertMatchesRegularExpression('/\p{Arabic}/u', $text['summary']);
                }
                $path = "/$locale/portfolio/$slug";
                $response = $this->get($path)->assertOk();
                $html = $response->getContent();
                $head = explode('</head>', $html)[0];
                $this->assertStringContainsString('dir="'.$dir.'"', $html);
                $this->assertSame(1, substr_count($head, '<title'));
                $this->assertStringContainsString(e($text['title']).' | ZFlow Solutions</title>', $head);
                $this->assertStringContainsString('name="description" content="'.e($text['description']).'"', $head);
                $this->assertStringContainsString('rel="canonical" href="'.url($path).'"', $head);
                $this->assertStringContainsString('property="og:url" content="'.url($path).'"', $head);
                $this->assertStringNotContainsString('og:image', $head);
                $this->assertStringContainsString('application/ld+json', $head);
                foreach (['ar', 'en', 'x-default'] as $lang) {
                    $this->assertStringContainsString('hreflang="'.$lang.'"', $head);
                }
                $titles[] = $text['title'];
                $allTitles[] = $text['title'];
                $descriptions[] = $text['description'];
                $props = $response->viewData('page')['props'];
                $this->assertSame($slug, $props['project']['slug']);
                $this->assertSame($text['name'], $props['project']['name']);
                $gallery = $props['project']['gallery'];
                $this->assertNotEmpty($gallery);
                $this->assertSame($gallery[0], $props['project']['cover']);
                $this->assertCount(count(config("portfolio.galleries.$slug")), $gallery);
                foreach ($gallery as $i => $image) {
                    $entry = config("portfolio.galleries.$slug.$i");
                    $this->assertTrue($entry['approved']);
                    $this->assertSame("/images/portfolio/$slug/".$entry['file'], $image['src']);
                    $this->assertNotEmpty($image['alt']);
                    $this->assertSame($entry['alt'][$locale], $image['alt']);
                    $this->assertFileExists(public_path($image['src']));
                    if (isset($entry['small'])) {
                        $this->assertStringContainsString($entry['small'], $image['srcset']);
                    }
                }
                $this->assertSame('CreativeWork', $props['seo']['schema']['@type']);
                $this->assertNotEmpty($props['related']);
                foreach ($props['related'] as $related) {
                    $this->assertNotSame($slug, $related['slug']);
                    $this->assertContains($related['slug'], self::SLUGS);
                }
                $this->assertPrivateDataAbsent($props);
            }
            $this->assertCount(18, array_unique($titles));
            $this->assertCount(18, array_unique($descriptions));
        }
        $this->assertCount(36, array_unique($allTitles));
    }

    public function test_roadik_is_only_available_in_the_isolated_review_catalog(): void
    {
        $this->get('/en/portfolio/roadik')->assertNotFound();
        $this->get('/ar/portfolio/roadik')->assertNotFound();
        $this->get('/sitemap.xml')->assertDontSee('/portfolio/roadik');
        config(['portfolio.projects' => config('portfolio.projects') + config('portfolio.pending')]);
        $catalog = app(PortfolioCatalog::class);
        $page = $catalog->listing('', '', 4);
        $this->assertSame(19, $page['total']);
        $this->assertSame(4, $page['pages']);
        $this->assertSame(['roadik'], array_column($page['projects'], 'slug'));
        $this->assertContains('roadik', array_column($catalog->related('gear'), 'slug'));
        foreach (['en' => 'Roadik', 'ar' => 'روديك'] as $locale => $name) {
            $path = "/$locale/portfolio/roadik";
            $this->get('/sitemap.xml')->assertSee(url($path));
            $this->assertSame(1, $catalog->listing($name, 'automotive', 1)['total']);
            $props = $this->get($path)->assertOk()->viewData('page')['props'];
            $this->assertSame($name, $props['project']['name']);
            $this->assertCount(6, $props['project']['features']);
            $this->assertCount(3, $props['related']);
            $this->assertSame([], $props['project']['technologies']);
            $this->assertArrayNotHasKey('creator', $props['seo']['schema']);
        }
    }

    private function assertPrivateDataAbsent(array $props): void
    {
        $data = json_encode($props, JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
        foreach (['cnc-hiring', 'CNC Recruitment', 'internal_reference_register', 'source_claims', 'github.com/', 'asset_id', 'publication_approval', 'portfolio-audit', 'selection.json', 'candidates/', 'contact-sheet', 'Deliver It', 'approval notes', 'TRUST', 'private sentinel'] as $needle) {
            $this->assertStringNotContainsString($needle, $data);
        }
    }

    public function test_work_stays_off_home_and_pagination_and_sitemap_match_public_routes(): void
    {
        $map = $this->get('/sitemap.xml')->assertOk()->getContent();
        $this->assertStringNotContainsString('cnc-hiring', $map);
        foreach (['en', 'ar'] as $locale) {
            $base = "/$locale/portfolio";
            $this->assertStringContainsString('<loc>'.url($base).'</loc>', $map);
            $home = $this->get("/$locale")->assertOk()->viewData('page')['props'];
            $this->assertArrayNotHasKey('featured', $home);
            $this->assertArrayNotHasKey('projects', $home);
            $this->assertCount(3, app(PortfolioCatalog::class)->featured());
            $this->assertSame($locale === 'en' ? 'Our Work' : 'أعمالنا', $home['t']['nav']['portfolio']);
            $this->assertSame($locale === 'en' ? 'Projects & Case Studies' : 'المشاريع ودراسات الحالة', $home['t']['portfolio']['title']);
            $this->assertPrivateDataAbsent($home);
            $slugs = [];
            for ($n = 1; $n <= 3; $n++) {
                $url = $base.($n === 1 ? '' : '?page='.$n);
                $response = $this->get($url)->assertOk();
                $response->assertSee('rel="canonical" href="'.url($url).'"', false);
                $props = $response->viewData('page')['props'];
                $this->assertPrivateDataAbsent($props);
                $this->assertSame(18, $props['total']);
                $this->assertCount(6, $props['projects']);
                foreach ($props['projects'] as $card) {
                    $this->assertEqualsCanonicalizing(['slug', 'name', 'category', 'summary', 'platform', 'industry', 'cover'], array_keys($card));
                    $this->assertNotEmpty($card['cover']['src']);
                    $slugs[] = $card['slug'];
                    $this->assertStringContainsString('<loc>'.url($base.'/'.$card['slug']).'</loc>', $map);
                }
            }
            $this->assertEqualsCanonicalizing(self::SLUGS, $slugs);
            foreach (['cnc-hiring', 'unknown', 'deliver-it', '../invalid'] as $invalid) {
                $this->get("$base/$invalid")->assertNotFound();
            }
        }
    }

    public function test_bilingual_search_filters_pagination_and_grouping(): void
    {
        $this->get('/ar/portfolio?category=transport&q=gEaR')->assertOk()->assertSee('noindex,follow');
        $catalog = app(PortfolioCatalog::class);
        $this->assertSame(2, $catalog->listing('gear', 'transport', 1)['total']);
        $this->assertSame(0, $catalog->listing('gear', 'education', 1)['total']);
        $this->assertSame(3, $catalog->listing('طوق', '', 1)['total']);
        $this->assertSame('a2-store', $catalog->listing('a2', '', 1)['projects'][0]['slug']);
        $this->assertSame('gear-captain', $catalog->related('gear')[0]['slug']);
        $this->assertEqualsCanonicalizing(['tog-pos', 'tog-windows'], array_column(array_slice($catalog->related('tog-local'), 0, 2), 'slug'));
        foreach ($catalog->categories() as $category) {
            $this->assertGreaterThan(0, $catalog->listing('', $category, 1)['total']);
        }
        foreach (['page=4', 'page=0', 'category=unknown', 'q[]=test'] as $invalid) {
            $this->get('/en/portfolio?'.$invalid)->assertNotFound();
        }
        $this->get('/fr/portfolio')->assertNotFound();
    }

    public function test_private_fields_and_uncleared_media_never_enter_props(): void
    {
        config(['portfolio.projects.gear.notes' => 'private sentinel', 'portfolio.galleries.gear' => [
            ['file' => 'private.jpg', 'approved' => false, 'alt' => ['en' => 'private sentinel', 'ar' => 'صورة']],
            ['file' => '../../private.jpg', 'approved' => true, 'alt' => ['en' => 'private sentinel', 'ar' => 'صورة']],
        ]]);
        $response = $this->get('/en/portfolio/gear', ['X-Inertia' => 'true', 'X-Inertia-Version' => $this->get('/en/portfolio')->viewData('page')['version']])->assertOk();
        $this->assertSame([], $response->json('props.project.gallery'));
        $this->assertPrivateDataAbsent($response->json('props'));
    }

    public function test_only_approved_local_files_with_bilingual_alt_text_reach_the_detail_gallery(): void
    {
        $root = sys_get_temp_dir().'/portfolio-'.bin2hex(random_bytes(12));
        $path = $root.'/images/portfolio/gear';
        mkdir($path, 0700, true);
        copy(public_path('images/brand/zflow-icon.webp'), $path.'/sample.webp');
        [$width, $height] = getimagesize($path.'/sample.webp');
        $this->app->usePublicPath($root);
        try {
            $image = ['file' => 'sample.webp', 'approved' => true, 'alt' => ['en' => 'Route', 'ar' => 'المسار']];
            config(['portfolio.galleries.gear' => [
                ['approved' => false] + $image,
                ['alt' => ['en' => 'Route']] + $image,
                ['file' => 'absent.webp'] + $image,
                $image,
            ]]);
            foreach ($image['alt'] as $locale => $alt) {
                app()->setLocale($locale);
                $catalog = app(PortfolioCatalog::class);
                $expected = ['src' => '/images/portfolio/gear/sample.webp', 'alt' => $alt, 'width' => $width, 'height' => $height, 'frame' => 'art'];
                $this->assertSame([$expected], $catalog->detail('gear')['gallery']);
                $this->assertSame($expected, $catalog->cards(['gear'])[0]['cover']);
                $this->assertArrayNotHasKey('gallery', $catalog->listing('gear', '', 1)['projects'][0]);
            }
        } finally {
            unlink($path.'/sample.webp');
            rmdir($path);
            rmdir($root.'/images/portfolio');
            rmdir($root.'/images');
            rmdir($root);
        }
    }
}
