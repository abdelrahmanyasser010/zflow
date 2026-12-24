<?php

namespace App\Http\Controllers;

abstract class Controller
{
    protected function organizationSchema(): array
    {
        return [
            '@type' => 'Organization',
            '@id' => rtrim(url('/'), '/').'/#organization',
            'name' => 'ZFlow Solutions',
            'url' => url('/'),
            'logo' => asset('images/brand/zflow-light.webp'),
            'description' => __('site.hero.subtitle'),
            'areaServed' => array_map(
                fn (string $name) => ['@type' => 'Country', 'name' => $name],
                ['Egypt', 'Saudi Arabia', 'United Arab Emirates'],
            ),
        ];
    }
}
