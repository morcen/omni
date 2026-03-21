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
            'appInfo'     => $this->appInfo->collect(),
            'cacheStatus' => $this->cacheStatus->collect(),
            'drivers'     => $this->drivers->collect(),
            'routes'      => $this->routes->collect(),
            'migrations'  => $this->migrations->collect(),
            'schedule'    => $this->schedule->collect(),
            'events'      => $this->events->collect(),
            'database'    => $this->database->collect(),
        ]);
    }
}
