<?php

namespace Morcen\Omni\Tests;

use Illuminate\Support\Facades\Artisan;
use Morcen\Omni\OmniServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [
            OmniServiceProvider::class,
        ];
    }

    protected function getEnvironmentSetUp($app): void
    {
        $app['config']->set('app.key', 'base64:'.base64_encode(random_bytes(32)));
        $app['config']->set('omni.enabled', true);
    }

    protected function tearDown(): void
    {
        // Prevent route:cache calls from polluting subsequent tests.
        Artisan::call('route:clear');

        parent::tearDown();
    }
}
