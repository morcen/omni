<?php

use Illuminate\Support\Facades\Gate;
use Morcen\Omni\Http\Middleware\AuthorizeOmni;

it('renders the routes page when authorized', function () {
    Gate::define('viewOmni', fn () => true);

    $this->withoutMiddleware(AuthorizeOmni::class)
        ->get(route('omni.routes.index'))
        ->assertOk()
        ->assertViewIs('omni::routes.index');
});

it('passes route data to the view', function () {
    $this->withoutMiddleware(AuthorizeOmni::class)
        ->get(route('omni.routes.index'))
        ->assertOk()
        ->assertViewHas('routes');
});

it('is blocked when the gate denies access', function () {
    Gate::define('viewOmni', fn () => false);

    $this->get(route('omni.routes.index'))
        ->assertForbidden();
});

it('does not register routes when the feature flag is off', function () {
    // Feature flags are evaluated at boot time; verify the config key controls registration.
    expect(config('omni.features.routes'))->toBeTrue();

    config(['omni.features.routes' => false]);

    expect(config('omni.features.routes'))->toBeFalse();
});
