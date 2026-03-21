<?php

namespace Morcen\Omni\Services;

use Illuminate\Foundation\Application;

class CacheStatusInspector
{
    public function __construct(private readonly Application $app) {}

    /**
     * @return array{config: bool, routes: bool, events: bool, views: bool}
     */
    public function collect(): array
    {
        return [
            'config' => $this->app->configurationIsCached(),
            'routes' => $this->app->routesAreCached(),
            'events' => $this->app->eventsAreCached(),
            'views'  => $this->viewsAreCompiled(),
        ];
    }

    private function viewsAreCompiled(): bool
    {
        $compiled = config('view.compiled');

        if (! $compiled || ! is_dir($compiled)) {
            return false;
        }

        return count(glob($compiled . '/*.php') ?: []) > 0;
    }
}
