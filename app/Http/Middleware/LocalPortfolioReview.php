<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LocalPortfolioReview
{
    public function handle(Request $request, Closure $next): Response
    {
        $manifest = storage_path('app/private/portfolio/selection.json');
        if (! app()->environment('local') || ! $request->isMethod('GET')
            || ! $request->is('en/portfolio', 'ar/portfolio', 'en/portfolio/*', 'ar/portfolio/*', 'sitemap.xml', '_review/*')
            || $request->getHost() !== '127.0.0.1' || $request->server('REMOTE_ADDR') !== '127.0.0.1'
            || $request->headers->has('forwarded') || $request->headers->has('x-forwarded-for')
            || $request->headers->has('x-forwarded-host') || $request->headers->has('cf-ray')
            || ! is_file($manifest)) {
            return $next($request);
        }

        $original = config('portfolio');
        $selection = json_decode(file_get_contents($manifest), true, flags: JSON_THROW_ON_ERROR);
        try {
            config([
                'portfolio.projects' => array_intersect_key($original['pending'], $selection) + $original['projects'],
                'portfolio.review' => $selection,
            ]);
            $response = $next($request);
            $response->headers->set('X-Robots-Tag', 'noindex, nofollow');
            $response->headers->set('Cache-Control', 'private, no-store');

            return $response;
        } finally {
            config(['portfolio' => $original]);
        }
    }
}
