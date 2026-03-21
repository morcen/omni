<?php

use Illuminate\Support\Facades\Route;
use Morcen\Omni\Http\Controllers\CacheController;
use Morcen\Omni\Http\Controllers\ConfigController;
use Morcen\Omni\Http\Controllers\DashboardController;
use Morcen\Omni\Http\Controllers\LogsController;
use Morcen\Omni\Http\Controllers\Make\MakeController;
use Morcen\Omni\Http\Controllers\QueueController;
use Morcen\Omni\Http\Controllers\Routes\RoutesCacheController;
use Morcen\Omni\Http\Controllers\Routes\RoutesController;

if (! config('omni.enabled', true)) {
    return;
}

$path = config('omni.path', 'omni');
$middleware = array_merge(config('omni.middleware', ['web']), ['omni.auth']);

Route::prefix($path)
    ->middleware($middleware)
    ->name('omni.')
    ->group(function () {
        if (config('omni.features.dashboard', true)) {
            Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        }

        if (config('omni.features.make', true)) {
            Route::get('/make/model', [MakeController::class, 'model'])->name('make.model');
            Route::post('/make/model', [MakeController::class, 'generateModel'])->name('make.model.generate');
        }

        if (config('omni.features.routes', true)) {
            Route::get('/routes', [RoutesController::class, 'index'])->name('routes.index');
            Route::post('/routes/cache', [RoutesCacheController::class, 'cache'])->name('routes.cache');
            Route::post('/routes/clear', [RoutesCacheController::class, 'clear'])->name('routes.clear');
        }

        if (config('omni.features.logs', true)) {
            Route::get('/logs', [LogsController::class, 'index'])->name('logs.index');
        }

        if (config('omni.features.queue', true)) {
            Route::get('/queue', [QueueController::class, 'index'])->name('queue.index');
        }

        if (config('omni.features.cache', true)) {
            Route::get('/cache', [CacheController::class, 'index'])->name('cache.index');
        }

        if (config('omni.features.config', true)) {
            Route::get('/config', [ConfigController::class, 'index'])->name('config.index');
        }
    });
