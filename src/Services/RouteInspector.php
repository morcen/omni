<?php

namespace Morcen\Omni\Services;

use Illuminate\Routing\Route;
use Illuminate\Routing\Router;

class RouteInspector
{
    public function __construct(private readonly Router $router) {}

    /**
     * @return array<int, array{method: string, uri: string, name: string, action: string, middleware: string, domain: string, is_vendor: bool}>
     */
    public function collect(): array
    {
        $stripNamespace = config('omni.routes.strip_namespace', '');

        $routes = [];

        foreach ($this->router->getRoutes() as $route) {
            /** @var Route $route */
            $action = $route->getActionName();

            $routes[] = [
                'method'     => implode('|', $route->methods()),
                'uri'        => $route->uri(),
                'name'       => $route->getName() ?? '',
                'action'     => $stripNamespace
                    ? str_replace($stripNamespace, '', $action)
                    : $action,
                'middleware' => implode(', ', $route->gatherMiddleware()),
                'domain'     => $route->getDomain() ?? '',
                'is_vendor'  => $this->isVendorRoute($action),
            ];
        }

        return $routes;
    }

    private function isVendorRoute(string $action): bool
    {
        return str_contains($action, '\\') && ! str_starts_with($action, 'App\\');
    }
}
