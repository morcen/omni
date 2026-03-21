<?php

namespace Morcen\Omni\Services;

use Illuminate\Routing\Router;

class RouteSummaryInspector
{
    public function __construct(private readonly Router $router) {}

    /**
     * @return array{total: int, cached: bool, by_method: array<string, int>}
     */
    public function collect(): array
    {
        $routes    = $this->router->getRoutes()->getRoutes();
        $byMethod  = [];

        foreach ($routes as $route) {
            foreach ($route->methods() as $method) {
                if ($method === 'HEAD') {
                    continue;
                }
                $byMethod[$method] = ($byMethod[$method] ?? 0) + 1;
            }
        }

        ksort($byMethod);

        return [
            'total'     => count($routes),
            'cached'    => app()->routesAreCached(),
            'by_method' => $byMethod,
        ];
    }
}
