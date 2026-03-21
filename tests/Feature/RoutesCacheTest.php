<?php

use Illuminate\Support\Facades\Gate;
use Morcen\Omni\Http\Middleware\AuthorizeOmni;

it('returns json from the clear cache endpoint', function () {
    $this->withoutMiddleware(AuthorizeOmni::class)
        ->postJson(route('omni.routes.clear'))
        ->assertOk()
        ->assertJsonStructure(['success', 'output']);
});

it('returns json from the cache endpoint', function () {
    $this->withoutMiddleware(AuthorizeOmni::class)
        ->postJson(route('omni.routes.cache'))
        ->assertJsonStructure(['success', 'output']);
});

it('blocks cache endpoints when gate denies access', function () {
    Gate::define('viewOmni', fn () => false);

    $this->postJson(route('omni.routes.clear'))->assertForbidden();
    $this->postJson(route('omni.routes.cache'))->assertForbidden();
});
