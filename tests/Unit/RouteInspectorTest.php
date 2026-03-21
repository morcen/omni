<?php

use Morcen\Omni\Services\RouteInspector;

it('collects routes as an array', function () {
    $inspector = app(RouteInspector::class);
    $routes = $inspector->collect();

    expect($routes)->toBeArray();

    if (count($routes) > 0) {
        expect($routes[0])->toHaveKeys(['method', 'uri', 'name', 'action', 'middleware']);
    }
});

it('strips the configured namespace from action strings', function () {
    config(['omni.routes.strip_namespace' => 'App\\Http\\Controllers\\']);

    app('router')->get('/test-strip', ['uses' => 'App\\Http\\Controllers\\FooController@index']);

    $inspector = app(RouteInspector::class);
    $routes = $inspector->collect();

    $match = collect($routes)->firstWhere('uri', 'test-strip');
    expect($match['action'])->toBe('FooController@index');
});
