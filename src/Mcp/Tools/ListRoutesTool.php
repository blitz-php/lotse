<?php

declare(strict_types=1);

/**
 * This file is part of Blitz PHP framework - Lotse.
 *
 * (c) 2026 Dimitri Sitchet Tomkeu <devcode.dst@gmail.com>
 *
 * For the full copyright and license information, please view
 * the LICENSE file that was distributed with this source code.
 */

namespace BlitzPHP\Lotse\Mcp\Tools;

use BlitzPHP\Cli\Commands\Routes\MiddlewareCollector;
use BlitzPHP\Cli\Commands\Routes\SampleURIGenerator;
use BlitzPHP\Lotse\Mcp\ToolInterface;
use BlitzPHP\Lotse\Mcp\ToolResult;
use BlitzPHP\Router\DefinedRouteCollector;
use BlitzPHP\Router\RouteCollection;
use Throwable;

/**
 * Liste les routes HTTP/CLI enregistrées dans l'application BlitzPHP.
 */
final class ListRoutesTool implements ToolInterface
{
    public function name(): string
    {
        return 'list-routes';
    }

    public function description(): string
    {
        return 'List registered BlitzPHP routes with HTTP methods, URI patterns, route names, handlers, and middlewares.';
    }

    public function inputSchema(): array
    {
        return [
            'type'       => 'object',
            'properties' => [
                'method' => [
                    'type'        => 'string',
                    'description' => 'Filter by HTTP method (GET, POST, PUT, PATCH, DELETE, etc.).',
                ],
                'path' => [
                    'type'        => 'string',
                    'description' => 'Filter routes containing this URI substring.',
                ],
                'name' => [
                    'type'        => 'string',
                    'description' => 'Filter routes whose name contains this substring.',
                ],
                'handler' => [
                    'type'        => 'string',
                    'description' => 'Filter routes whose controller/handler contains this substring.',
                ],
            ],
        ];
    }

    public function execute(array $arguments): ToolResult
    {
        if (! function_exists('service') || ! class_exists(DefinedRouteCollector::class)) {
            return ToolResult::error('BlitzPHP router service is not booted in this context.');
        }

        try {
            /** @var RouteCollection $collection */
            $collection = service('routes')->loadRoutes();
            $collector  = new DefinedRouteCollector($collection);
            $rawRoutes  = $collector->collect();
        } catch (Throwable $e) {
            return ToolResult::error('Failed to collect routes: ' . $e->getMessage());
        }

        $methodFilter  = isset($arguments['method']) && is_string($arguments['method']) ? strtoupper(trim($arguments['method'])) : null;
        $pathFilter    = isset($arguments['path']) && is_string($arguments['path']) ? strtolower(trim($arguments['path'])) : null;
        $nameFilter    = isset($arguments['name']) && is_string($arguments['name']) ? strtolower(trim($arguments['name'])) : null;
        $handlerFilter = isset($arguments['handler']) && is_string($arguments['handler']) ? strtolower(trim($arguments['handler'])) : null;

        $sampleUriGen        = class_exists(SampleURIGenerator::class) ? new SampleURIGenerator($collection) : null;
        $middlewareCollector = class_exists(MiddlewareCollector::class) ? new MiddlewareCollector(false) : null;

        $routes = [];

        foreach ($rawRoutes as $entry) {
            $method  = strtoupper((string) ($entry['method'] ?? 'GET'));
            $uri     = (string) ($entry['route'] ?? '');
            $name    = (string) ($entry['name'] ?? $uri);
            $handler = (string) ($entry['handler'] ?? '');

            if ($methodFilter !== null && $methodFilter !== '' && $method !== $methodFilter) {
                continue;
            }
            if ($pathFilter !== null && $pathFilter !== '' && ! str_contains(strtolower($uri), $pathFilter)) {
                continue;
            }
            if ($nameFilter !== null && $nameFilter !== '' && ! str_contains(strtolower($name), $nameFilter)) {
                continue;
            }
            if ($handlerFilter !== null && $handlerFilter !== '' && ! str_contains(strtolower($handler), $handlerFilter)) {
                continue;
            }

            $middlewares = $collection->getFiltersForRoute($uri, strtolower($method));
            if ($middlewares === [] && $sampleUriGen !== null && $middlewareCollector !== null) {
                try {
                    $sampleUri   = $sampleUriGen->get($uri);
                    $middlewares = $middlewareCollector->get(strtolower($method), $sampleUri);
                } catch (Throwable) {
                    // Ignorer si le middleware ne peut pas être résolu statiquement
                }
            }

            $routes[] = [
                'method'      => $method,
                'route'       => $uri,
                'name'        => $name === $uri ? null : $name,
                'handler'     => $handler,
                'middlewares' => $middlewares,
            ];
        }

        return ToolResult::json([
            'total'  => count($routes),
            'routes' => $routes,
        ]);
    }
}
