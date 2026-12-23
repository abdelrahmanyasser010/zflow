<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function share(Request $request): array
    {
        // Lazy closures: Inertia evaluates shared props before route middleware,
        // but SetLocale runs as route middleware — so locale-dependent values
        // must be resolved later, at response-render time.
        return array_merge(parent::share($request), [
            'locale' => fn () => app()->getLocale(),
            'dir' => fn () => app()->getLocale() === 'ar' ? 'rtl' : 'ltr',
            't' => function () use ($request) {
                $copy = trans('site');
                // Product chapters are large and only the current detail uses one.
                $slug = $request->route('slug');
                if ($request->is('*/zoho/*') && isset($copy['products']['pages'][$slug])) {
                    $copy['products']['pages'] = [$slug => $copy['products']['pages'][$slug]];
                } else {
                    unset($copy['products']);
                }

                return $copy;
            },
            'whatsapp' => fn () => [
                'number' => config('services.whatsapp.number'),
                'message' => __('site.whatsapp.message'),
            ],
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'bookingReference' => fn () => $request->session()->get('booking_reference'),
            ],
            // Booking modal configuration (config/booking.php) — shared so the
            // frontend renders the same services/hours the backend enforces.
            // Published Zoho product detail pages (config/products.php) — the
            // products directory links these internally instead of externally.
            'productPages' => fn () => config('products.detail_pages'),
            'booking' => fn () => [
                'services' => config('booking.services'),
                'hours' => config('booking.hours'),
                'slotMinutes' => config('booking.slot_minutes'),
                'maxDays' => config('booking.max_days'),
                'timezone' => config('app.timezone'),
            ],
        ]);
    }
}
