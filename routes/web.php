<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect('/'.(request()->getPreferredLanguage(['en', 'ar']) ?? 'en')));

Route::get('/sitemap.xml', fn () => response()
    ->view('sitemap')
    ->header('Content-Type', 'application/xml; charset=UTF-8'));

if (app()->environment('local')) {
    Route::get('/_review/{slug}/{file}', function (string $slug, string $file) {
        $entries = config('portfolio.review')[$slug] ?? [];
        abort_unless(in_array($file, array_column($entries, 'file'), true)
            || in_array($file, array_column($entries, 'small'), true), 404);

        return response()->file(storage_path("app/private/portfolio/$slug/$file"));
    })->where(['slug' => '[a-z0-9-]+', 'file' => 'view-[0-9]+(-sm)?\.webp']);
}

Route::prefix('{locale}')->where(['locale' => 'en|ar'])->middleware('setlocale')->group(function () {
    Route::get('/', [PageController::class, 'home']);
    Route::get('/services', [PageController::class, 'services']);
    Route::get('/services/{slug}', [PageController::class, 'service'])->where('slug', '[a-z-]+');
    Route::get('/solutions', [PageController::class, 'solutions']);
    Route::get('/zoho', [PageController::class, 'zoho']);
    Route::get('/zoho/{slug}', [PageController::class, 'product'])->where('slug', '[a-z-]+');
    Route::get('/about', [PageController::class, 'about']);
    Route::get('/resources', [PageController::class, 'resources']);
    Route::get('/portfolio', [PortfolioController::class, 'index']);
    Route::get('/portfolio/{slug}', [PortfolioController::class, 'show'])->where('slug', '[a-z0-9-]+');
    Route::get('/privacy', [PageController::class, 'privacy']);
    Route::get('/contact', [PageController::class, 'contact']);
    Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:contact');
    Route::get('/bookings/availability', [BookingController::class, 'availability'])->middleware('throttle:availability');
    Route::post('/bookings', [BookingController::class, 'store'])->middleware('throttle:booking');
    Route::post('/newsletter', [NewsletterController::class, 'store'])->middleware('throttle:newsletter');
});
