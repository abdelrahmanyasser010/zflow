<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        $locale = $request->route('locale');
        abort_unless(in_array($locale, ['en', 'ar']), 404);
        app()->setLocale($locale);
        $request->route()->forgetParameter('locale');

        return $next($request);
    }
}
