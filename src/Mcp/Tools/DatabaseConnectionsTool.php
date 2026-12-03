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
use stdClass;
use Throwable;

/**
 * Liste les connexions de base de données configurées (sans exposer de mots de passe).
 */
final class DatabaseConnectionsTool implements ToolInterface
{
    public function name(): string
    {
        return 'database-connections';
    }

    public function description(): string
    {
        return 'List configured BlitzPHP database connection groups (driver, host, database, prefix) without exposing credentials.';
    }

    public function inputSchema(): array
    {
        return [
            'type'       => 'object',
            'properties' => new stdClass(),
        ];
    }

    public function execute(array $arguments): ToolResult
    {
        if (! function_exists('config')) {
            return ToolResult::error('BlitzPHP config service is not booted in this context.');
        }

        $dbConfig = config('database', []);
        if (! is_array($dbConfig) || $dbConfig === []) {
            return ToolResult::json([
                'active_connection' => null,
                'connections'       => [],
                'note'              => 'No database configuration found.',
            ]);
        }

        $activeGroup = $dbConfig['connection'] ?? 'default';
        if ($activeGroup === 'auto') {
            $activeGroup = defined('ENVIRONMENT') ? (string) ENVIRONMENT : 'default';
            if (! isset($dbConfig[$activeGroup])) {
                $activeGroup = 'default';
            }
        }

        $connections = [];

        foreach ($dbConfig as $group => $settings) {
            if (! is_array($settings) || ! isset($settings['driver'])) {
                continue;
            }

            $connections[$group] = [
                'driver'     => $settings['driver'] ?? null,
                'hostname'   => $settings['hostname'] ?? null,
                'port'       => $settings['port'] ?? null,
                'database'   => $settings['database'] ?? null,
                'prefix'     => $settings['prefix'] ?? '',
                'charset'    => $settings['charset'] ?? null,
                'is_default' => $group === $activeGroup,
            ];
        }

        $runtimePlatform = null;
        if (function_exists('service')) {
            try {
                $conn            = service('database');
                $runtimePlatform = [
                    'platform' => method_exists($conn, 'getPlatform') ? $conn->getPlatform() : null,
                    'version'  => method_exists($conn, 'getVersion') ? $conn->getVersion() : null,
                ];
            } catch (Throwable) {
                $runtimePlatform = null;
            }
        }

        return ToolResult::json([
            'active_connection' => $activeGroup,
            'runtime'           => $runtimePlatform,
            'connections'       => $connections,
        ]);
    }
}
