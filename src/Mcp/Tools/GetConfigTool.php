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

use BlitzPHP\Lotse\Lotse;
use BlitzPHP\Lotse\Mcp\ToolInterface;
use BlitzPHP\Lotse\Mcp\ToolResult;
use stdClass;
use Throwable;

/**
 * Lit les configurations BlitzPHP avec masquage automatique des secrets.
 */
final class GetConfigTool implements ToolInterface
{
    public function __construct(private readonly Lotse $lotse)
    {
    }

    public function name(): string
    {
        return 'get-config';
    }

    public function description(): string
    {
        return 'Read BlitzPHP configuration values using dot notation (e.g. "app.name", "database") with automatic secret redaction, or list available config groups.';
    }

    public function inputSchema(): array
    {
        return [
            'type'       => 'object',
            'properties' => [
                'key' => [
                    'type'        => 'string',
                    'description' => 'Configuration key in dot notation. Omit to list available configuration groups.',
                ],
            ],
        ];
    }

    public function execute(array $arguments): ToolResult
    {
        $key = isset($arguments['key']) && is_string($arguments['key']) ? trim($arguments['key']) : '';

        if ($key === '') {
            return ToolResult::json([
                'groups' => $this->discoverConfigGroups(),
            ]);
        }

        if (! function_exists('config')) {
            return ToolResult::error('BlitzPHP config service is not booted in this context.');
        }

        try {
            $sentinel = new stdClass();
            $value    = config($key, $sentinel);

            if ($value === $sentinel) {
                return ToolResult::error("Configuration key [{$key}] does not exist.");
            }
        } catch (Throwable $e) {
            return ToolResult::error("Unable to read config [{$key}]: " . $e->getMessage());
        }

        return ToolResult::json([
            'key'   => $key,
            'value' => $this->redact($value, $key),
        ]);
    }

    /**
     * Masque récursivement toute valeur associée à une clé sensible.
     */
    public function redact(mixed $value, string $keyPath = ''): mixed
    {
        if (is_array($value)) {
            $sanitized = [];

            foreach ($value as $k => $v) {
                $childPath     = $keyPath === '' ? (string) $k : $keyPath . '.' . $k;
                $sanitized[$k] = $this->isSensitiveKey((string) $k)
                    ? '***REDACTED***'
                    : $this->redact($v, $childPath);
            }

            return $sanitized;
        }

        if (is_object($value)) {
            return $this->redact((array) $value, $keyPath);
        }

        $segments = explode('.', $keyPath);
        $lastKey  = end($segments);
        if (is_string($lastKey) && $lastKey !== '' && $this->isSensitiveKey($lastKey)) {
            return '***REDACTED***';
        }

        return $value;
    }

    private function isSensitiveKey(string $key): bool
    {
        $lower         = strtolower($key);
        $sensitiveKeys = $this->lotse->config('sensitive_keys', []);

        if (! is_array($sensitiveKeys)) {
            return false;
        }

        foreach ($sensitiveKeys as $needle) {
            if (is_string($needle) && $needle !== '' && str_contains($lower, strtolower($needle))) {
                return true;
            }
        }

        return false;
    }

    /**
     * @return list<string>
     */
    private function discoverConfigGroups(): array
    {
        $groups   = [];
        $basePath = $this->lotse->basePath();

        $appConfigDir = defined('CONFIG_PATH')
            ? rtrim((string) CONFIG_PATH, '\\/')
            : $basePath . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'Config';

        $excluded = ['constants', 'paths', 'routes', 'Registrar', 'Services', 'autoload', 'middlewares', 'providers'];

        if (is_dir($appConfigDir)) {
            foreach (glob($appConfigDir . DIRECTORY_SEPARATOR . '*.php') ?: [] as $file) {
                $name = basename($file, '.php');
                if (! in_array($name, $excluded, true)) {
                    $groups[] = $name;
                }
            }
        }

        if (defined('SYST_PATH')) {
            $stubsDir = rtrim((string) SYST_PATH, '\\/') . DIRECTORY_SEPARATOR . 'Config' . DIRECTORY_SEPARATOR . 'stubs';
            if (is_dir($stubsDir)) {
                foreach (glob($stubsDir . DIRECTORY_SEPARATOR . '*.php') ?: [] as $file) {
                    $groups[] = basename($file, '.php');
                }
            }
        }

        if (function_exists('config')) {
            try {
                foreach (config()->registrar('config') as $names) {
                    if (is_array($names)) {
                        foreach ($names as $name) {
                            if (is_string($name)) {
                                $groups[] = $name;
                            }
                        }
                    }
                }
            } catch (Throwable) {
                // Ignorer si les registrars ne sont pas disponibles
            }
        }

        $groups = array_values(array_unique($groups));
        sort($groups);

        return $groups;
    }
}
