<?php

namespace App\Http\Controllers;

use App\Services\PortfolioCatalog;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PortfolioController extends Controller
{
    public function index(Request $request, PortfolioCatalog $catalog): Response
    {
        $categories = $catalog->categories();
        $query = $request->query('q', '');
        $category = $request->query('category', '');
        $page = filter_var($request->query('page', 1), FILTER_VALIDATE_INT);
        abort_unless(is_string($query) && mb_strlen($query) <= 100 && ($category === '' || in_array($category, $categories, true)) && $page > 0, 404);
        $query = trim($query);
        $listing = $catalog->listing($query, $category, $page);
        $suffix = $page > 1 ? ' · '.__('site.portfolio.page').' '.$page : '';

        return Inertia::render('Portfolio/Index', $listing + [
            'categories' => $categories,
            'seo' => [
                'title' => __('site.portfolio.title').$suffix.' | ZFlow Solutions',
                'description' => __('site.portfolio.intro').$suffix,
                'robots' => ($query !== '' || $category !== '') ? 'noindex,follow' : 'index,follow',
                'suffix' => $suffix && $query === '' && $category === '' ? '?page='.$page : '',
            ],
        ]);
    }

    public function show(string $slug, PortfolioCatalog $catalog): Response
    {
        $project = $catalog->detail($slug);
        $pending = isset(config('portfolio.pending')[$slug]);

        return Inertia::render('Portfolio/Show', [
            'project' => $project, 'related' => $catalog->related($slug),
            'seo' => [
                'title' => __("projects.$slug.title").' | ZFlow Solutions',
                'description' => __("projects.$slug.description"),
                'robots' => $pending ? 'noindex,nofollow' : 'index,follow',
                'suffix' => '',
                'schema' => [
                    '@context' => 'https://schema.org', '@type' => 'CreativeWork',
                    'name' => $project['name'], 'description' => $project['summary'],
                    'url' => url()->current(), 'inLanguage' => app()->getLocale(),
                    ...($pending ? [] : ['creator' => $this->organizationSchema()]),
                ],
            ],
        ]);
    }
}
