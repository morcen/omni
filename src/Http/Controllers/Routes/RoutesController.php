<?php

namespace Morcen\Omni\Http\Controllers\Routes;

use Illuminate\View\View;
use Morcen\Omni\Services\RouteInspector;

class RoutesController
{
    public function __construct(private readonly RouteInspector $inspector) {}

    public function index(): View
    {
        $routes = $this->inspector->collect();

        return view('omni::routes.index', compact('routes'));
    }
}
