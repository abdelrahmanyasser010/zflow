<?php

namespace App\Http\Controllers;

abstract class Controller
{
    protected function organizationSchema(): array
    {
        return [
            '@type' => 'Organization',
            'name' => 'ZFlow Solutions',
            'logo' => asset('images/brand/zflow-light.webp'),
        ];
    }
}
