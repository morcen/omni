<?php

namespace Morcen\Omni\Http\Controllers;

use Illuminate\View\View;
use Morcen\Omni\Services\AppInfoInspector;
use Morcen\Omni\Services\CacheStatusInspector;
use Morcen\Omni\Services\DatabaseInspector;
use Morcen\Omni\Services\DriverInspector;
use Morcen\Omni\Services\EventInspector;
use Morcen\Omni\Services\MigrationInspector;
use Morcen\Omni\Services\RouteSummaryInspector;
use Morcen\Omni\Services\ScheduleInspector;

class DashboardController
{
    public function __construct(
        private readonly AppInfoInspector $appInfo,
        private readonly CacheStatusInspector $cacheStatus,
        private readonly DriverInspector $drivers,
        private readonly RouteSummaryInspector $routes,
        private readonly MigrationInspector $migrations,
        private readonly ScheduleInspector $schedule,
        private readonly EventInspector $events,
        private readonly DatabaseInspector $database,
    ) {}

    public function index(): View
    {
        return view('omni::dashboard', [
            'appInfo'     => $this->safeCollect(fn () => $this->appInfo->collect(), []),
            'cacheStatus' => $this->safeCollect(fn () => $this->cacheStatus->collect(), ['config' => false, 'routes' => false, 'events' => false, 'views' => false]),
            'drivers'     => $this->safeCollect(fn () => $this->drivers->collect(), ['database' => 'unknown', 'cache' => 'unknown', 'queue' => 'unknown', 'mail' => 'unknown', 'session' => 'unknown', 'log' => 'unknown', 'broadcasting' => null]),
            'routes'      => $this->safeCollect(fn () => $this->routes->collect(), ['total' => 0, 'cached' => false, 'by_method' => []]),
            'migrations'  => $this->safeCollect(fn () => $this->migrations->collect(), ['repository_exists' => false, 'total' => 0, 'ran' => 0, 'pending' => 0]),
            'schedule'    => $this->safeCollect(fn () => $this->schedule->collect(), ['total' => 0, 'tasks' => []]),
            'events'      => $this->safeCollect(fn () => $this->events->collect(), ['event_count' => 0, 'listener_count' => 0, 'events' => []]),
            'database'    => $this->safeCollect(fn () => $this->database->collect(), ['available' => false, 'driver' => '', 'database' => '', 'table_count' => 0]),
        ]);
    }

    private function safeCollect(callable $fn, array $fallback): array
    {
        try {
            return $fn();
        } catch (\Throwable $e) {
            report($e);

            return $fallback;
        }
    }
}
