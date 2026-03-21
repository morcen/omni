<?php

namespace Morcen\Omni;

use Illuminate\Contracts\Events\Dispatcher;
use Illuminate\Support\Facades\Gate;
use Morcen\Omni\Http\Middleware\AuthorizeOmni;
use Morcen\Omni\Services\EventInspector;
use Morcen\Omni\Services\RouteInspector;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class OmniServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        $package
            ->name('omni')
            ->hasConfigFile()
            ->hasViews()
            ->hasRoute('web');
    }

    public function packageBooted(): void
    {
        Gate::define('viewOmni', function ($user = null) {
            return app()->environment('local');
        });

        $this->app['router']->aliasMiddleware('omni.auth', AuthorizeOmni::class);

        $this->app->bind(RouteInspector::class);

        $this->app->bind(EventInspector::class, fn ($app) =>
            new EventInspector($app->make(Dispatcher::class))
        );
    }
}
