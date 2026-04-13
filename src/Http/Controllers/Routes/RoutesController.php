<?php

namespace Morcen\Omni\Http\Controllers\Routes;

use Illuminate\View\View;
use Morcen\Omni\Services\RouteInspector;

class RoutesController
{
    public function __construct(private readonly RouteInspector $inspector) {}

    public function index(): View
    {
        try {
            $routes = $this->inspector->collect();
            $error = null;
        } catch (\Throwable $e) {
            report($e);
            $routes = [];
            $error = 'Could not load routes. Check the application logs for details.';
        }

        return view('omni::routes.index', compact('routes', 'error'));
    }
}
