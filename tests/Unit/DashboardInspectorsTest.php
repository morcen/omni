<?php

use Morcen\Omni\Services\AppInfoInspector;
use Morcen\Omni\Services\CacheStatusInspector;
use Morcen\Omni\Services\DriverInspector;
use Morcen\Omni\Services\EventInspector;
use Morcen\Omni\Services\MigrationInspector;
use Morcen\Omni\Services\RouteSummaryInspector;
use Morcen\Omni\Services\ScheduleInspector;

it('AppInfoInspector returns expected keys', function () {
    $data = app(AppInfoInspector::class)->collect();

    expect($data)->toHaveKeys(['name', 'laravel_version', 'php_version', 'environment', 'debug', 'maintenance', 'timezone', 'locale', 'url']);
    expect($data['environment'])->toBeString();
    expect($data['debug'])->toBeBool();
    expect($data['maintenance'])->toBeBool();
});

it('CacheStatusInspector returns boolean flags', function () {
    $data = app(CacheStatusInspector::class)->collect();

    expect($data)->toHaveKeys(['config', 'routes', 'events', 'views']);
    expect($data['config'])->toBeBool();
    expect($data['routes'])->toBeBool();
});

it('DriverInspector returns expected driver keys', function () {
    $data = app(DriverInspector::class)->collect();

    expect($data)->toHaveKeys(['database', 'cache', 'queue', 'mail', 'session', 'log', 'broadcasting']);
});

it('RouteSummaryInspector returns total and method breakdown', function () {
    $data = app(RouteSummaryInspector::class)->collect();

    expect($data)->toHaveKeys(['total', 'cached', 'by_method']);
    expect($data['total'])->toBeInt();
    expect($data['cached'])->toBeBool();
    expect($data['by_method'])->toBeArray();
});

it('MigrationInspector returns expected structure', function () {
    $data = app(MigrationInspector::class)->collect();

    expect($data)->toHaveKeys(['repository_exists', 'total', 'ran', 'pending']);
    expect($data['total'])->toBeInt()->toBeGreaterThanOrEqual(0);
});

it('ScheduleInspector returns total and tasks list', function () {
    $data = app(ScheduleInspector::class)->collect();

    expect($data)->toHaveKeys(['total', 'tasks']);
    expect($data['total'])->toBeInt();
    expect($data['tasks'])->toBeArray();
});

it('EventInspector returns event and listener counts', function () {
    $data = app(EventInspector::class)->collect();

    expect($data)->toHaveKeys(['event_count', 'listener_count', 'events']);
    expect($data['event_count'])->toBeInt();
    expect($data['listener_count'])->toBeInt();
});
