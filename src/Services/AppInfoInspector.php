<?php

namespace Morcen\Omni\Services;

use Illuminate\Foundation\Application;

class AppInfoInspector
{
    public function __construct(private readonly Application $app) {}

    /**
     * @return array{name: string, laravel_version: string, php_version: string, environment: string, debug: bool, maintenance: bool, timezone: string, locale: string, url: string}
     */
    public function collect(): array
    {
        return [
            'name'             => config('app.name', 'Laravel'),
            'laravel_version'  => $this->app->version(),
            'php_version'      => PHP_VERSION,
            'environment'      => $this->app->environment(),
            'debug'            => (bool) config('app.debug'),
            'maintenance'      => $this->app->isDownForMaintenance(),
            'timezone'         => config('app.timezone', 'UTC'),
            'locale'           => config('app.locale', 'en'),
            'url'              => config('app.url', 'http://localhost'),
        ];
    }
}
