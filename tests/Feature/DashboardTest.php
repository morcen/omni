<?php

use Illuminate\Support\Facades\Gate;
use Morcen\Omni\Http\Middleware\AuthorizeOmni;

it('renders the dashboard', function () {
    $this->withoutMiddleware(AuthorizeOmni::class)
        ->get(route('omni.dashboard'))
        ->assertOk()
        ->assertViewIs('omni::dashboard');
});

it('passes all expected data to the dashboard view', function () {
    $this->withoutMiddleware(AuthorizeOmni::class)
        ->get(route('omni.dashboard'))
        ->assertOk()
        ->assertViewHas('appInfo')
        ->assertViewHas('cacheStatus')
        ->assertViewHas('drivers')
        ->assertViewHas('routes')
        ->assertViewHas('migrations')
        ->assertViewHas('schedule')
        ->assertViewHas('events')
        ->assertViewHas('database');
});

it('is blocked when the gate denies access', function () {
    Gate::define('viewOmni', fn () => false);

    $this->get(route('omni.dashboard'))
        ->assertForbidden();
});
