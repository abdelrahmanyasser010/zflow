<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    public function createApplication()
    {
        $app = parent::createApplication();

        // Stop before RefreshDatabase runs, even if shell variables override phpunit.xml.
        if (! $app->environment('testing') || config('database.default') !== 'sqlite'
            || config('database.connections.sqlite.database') !== ':memory:'
            || config('database.connections.sqlite.url') || config('mail.default') !== 'array'
            || config('queue.default') !== 'sync' || config('cache.default') !== 'array'
            || config('session.driver') !== 'array') {
            throw new \RuntimeException('Tests require isolated in-memory SQLite, array mail/cache/sessions and sync queue.');
        }

        return $app;
    }
}
