<?php

namespace App\Http\Controllers;

use App\Models\YoutubeVideo;
use App\Services\PortfolioCatalog;
use Inertia\Inertia;
use Inertia\Response;

class PageController extends Controller
{
    private function page(string $component, array $props = []): Response
    {
        $key = strtolower($component);
        [$title, $description] = match ($component) {
            'Service' => [$props['content']['title'].' | ZFlow Solutions', $props['content']['description']],
            'Product' => [__("site.products.pages.{$props['slug']}.meta.title"), __("site.products.pages.{$props['slug']}.meta.desc")],
            'Privacy' => [__('privacy.title').' | ZFlow Solutions', __('privacy.summary')],
            default => [__("site.meta.{$key}_title"), __("site.meta.{$key}_desc")],
        };
        $type = match ($component) {
            'Service' => 'Service',
            'Home' => 'WebSite',
            'Contact' => 'ContactPage',
            'About' => 'AboutPage',
            default => 'WebPage',
        };

        $organization = $this->organizationSchema();

        return Inertia::render($component, $props + ['seo' => [
            'title' => $title,
            'description' => $description,
            'robots' => 'index,follow',
            'schema' => [
                '@context' => 'https://schema.org', '@type' => $type,
                'name' => $title, 'description' => $description,
                'url' => url()->current(),
                ...($component === 'Service'
                    ? [
                        'provider' => $organization,
                        'serviceType' => $props['content']['title'],
                        'areaServed' => $organization['areaServed'],
                    ]
                    : ['inLanguage' => app()->getLocale(), 'publisher' => $organization]),
            ],
        ]]);
    }

    private function videos(int $n)
    {
        return YoutubeVideo::orderByDesc('published_at')->limit($n)->get(['video_id', 'title', 'thumbnail', 'published_at']);
    }

    public function home()
    {
        return $this->page('Home', ['videos' => $this->videos(3)]);
    }

    public function services(PortfolioCatalog $catalog)
    {
        return $this->page('Services', ['examples' => $catalog->cards(['edubridge', 'parcel-operations', 'a2-store'])]);
    }

    public function service(string $slug, PortfolioCatalog $catalog): Response
    {
        $service = config('expertise')[$slug] ?? abort(404);

        return $this->page('Service', [
            'family' => $service['family'],
            'content' => __('expertise.'.$service['family']),
            'examples' => $catalog->cards($service['projects']),
        ]);
    }

    public function solutions()
    {
        return $this->page('Solutions');
    }

    public function zoho()
    {
        return $this->page('Zoho');
    }

    public function product(string $slug)
    {
        abort_unless(in_array($slug, config('products.detail_pages'), true), 404);

        return $this->page('Product', ['slug' => $slug]);
    }

    public function about()
    {
        return $this->page('About');
    }

    public function resources()
    {
        return $this->page('Resources', ['videos' => $this->videos(24)]);
    }

    public function privacy()
    {
        return $this->page('Privacy', ['policy' => trans('privacy')]);
    }

    public function contact()
    {
        return $this->page('Contact');
    }
}
