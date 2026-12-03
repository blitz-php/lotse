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

use BlitzPHP\Lotse\Mcp\ToolInterface;
use BlitzPHP\Lotse\Mcp\ToolResult;
use Throwable;

/**
 * Résout une URL absolue à partir d'un chemin relatif ou d'une route nommée BlitzPHP.
 */
final class GetAbsoluteUrlTool implements ToolInterface
{
    public function name(): string
    {
        return 'get-absolute-url';
    }

    public function description(): string
    {
        return 'Generate an absolute URL for a relative path or a named BlitzPHP route.';
    }

    public function inputSchema(): array
    {
        return [
            'type'       => 'object',
            'properties' => [
                'path' => [
                    'type'        => 'string',
                    'description' => 'Relative URI path (e.g. "/api/users").',
                ],
                'route' => [
                    'type'        => 'string',
                    'description' => 'Named BlitzPHP route alias.',
                ],
                'params' => [
                    'type'        => 'array',
                    'description' => 'Positional parameters for the named route.',
                    'items'       => ['type' => 'string'],
                ],
            ],
        ];
    }

    public function execute(array $arguments): ToolResult
    {
        $routeName = isset($arguments['route']) && is_string($arguments['route']) ? trim($arguments['route']) : '';
        $path      = isset($arguments['path']) && is_string($arguments['path']) ? trim($arguments['path']) : '/';
        $params    = is_array($arguments['params'] ?? null) ? array_values($arguments['params']) : [];

        if ($routeName !== '') {
            if (function_exists('route')) {
                try {
                    return ToolResult::json([
                        'route' => $routeName,
                        'url'   => (string) route($routeName, ...$params),
                    ]);
                } catch (Throwable $e) {
                    return ToolResult::error("Failed to resolve route [{$routeName}]: " . $e->getMessage());
                }
            }

            if (function_exists('url_to')) {
                try {
                    return ToolResult::json([
                        'route' => $routeName,
                        'url'   => (string) url_to($routeName, ...$params),
                    ]);
                } catch (Throwable $e) {
                    return ToolResult::error("Failed to resolve route [{$routeName}]: " . $e->getMessage());
                }
            }

            return ToolResult::error('Route URL helpers are not booted in this context.');
        }

        $baseUrl = 'http://localhost:3300';
        if (function_exists('config')) {
            $configured = config('app.base_url', null);
            if (is_string($configured) && $configured !== '') {
                $baseUrl = $configured;
            }
        }

        $url = rtrim($baseUrl, '/') . '/' . ltrim($path, '/');

        return ToolResult::json([
            'path' => $path,
            'url'  => $url,
        ]);
    }
}
