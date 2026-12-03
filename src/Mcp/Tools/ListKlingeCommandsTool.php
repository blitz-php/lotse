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

use BlitzPHP\Cli\Console\Command;
use BlitzPHP\Lotse\Mcp\ToolInterface;
use BlitzPHP\Lotse\Mcp\ToolResult;
use ReflectionClass;
use Throwable;

/**
 * Liste les commandes Klinge disponibles (framework, packages et application).
 */
final class ListKlingeCommandsTool implements ToolInterface
{
    public function name(): string
    {
        return 'list-klinge-commands';
    }

    public function description(): string
    {
        return 'List all available Klinge CLI commands (name, group, description, arguments, and options).';
    }

    public function inputSchema(): array
    {
        return [
            'type'       => 'object',
            'properties' => [
                'group' => [
                    'type'        => 'string',
                    'description' => 'Filter commands by group name.',
                ],
                'search' => [
                    'type'        => 'string',
                    'description' => 'Filter commands whose name or description matches this substring.',
                ],
            ],
        ];
    }

    public function execute(array $arguments): ToolResult
    {
        if (! function_exists('service') || ! class_exists(Command::class)) {
            return ToolResult::error('BlitzPHP CLI locator is not booted in this context.');
        }

        $groupFilter  = isset($arguments['group']) && is_string($arguments['group']) && $arguments['group'] !== '' ? strtolower(trim($arguments['group'])) : null;
        $searchFilter = isset($arguments['search']) && is_string($arguments['search']) && $arguments['search'] !== '' ? strtolower(trim($arguments['search'])) : null;

        try {
            $locator = service('locator');
            $files   = array_unique(array_merge(
                $locator->listFiles('Commands/'),
                $locator->listFiles('Cli/Commands/'),
            ));
        } catch (Throwable $e) {
            return ToolResult::error('Failed to discover Klinge commands: ' . $e->getMessage());
        }

        $commands = [];

        foreach ($files as $file) {
            $className = $locator->findQualifiedNameFromPath($file);
            if ($className === false || ! class_exists($className)) {
                continue;
            }

            try {
                $ref = new ReflectionClass($className);
                if (! $ref->isInstantiable() || ! $ref->isSubclassOf(Command::class)) {
                    continue;
                }

                $defaults    = $ref->getDefaultProperties();
                $name        = (string) ($defaults['name'] ?? '');
                $group       = (string) ($defaults['group'] ?? 'General');
                $description = (string) ($defaults['description'] ?? '');

                if ($name === '') {
                    continue;
                }
                if ($groupFilter !== null && ! str_contains(strtolower($group), $groupFilter)) {
                    continue;
                }
                if ($searchFilter !== null && ! str_contains(strtolower($name . ' ' . $description), $searchFilter)) {
                    continue;
                }

                $commands[] = [
                    'name'        => $name,
                    'group'       => $group,
                    'description' => $description,
                    'alias'       => (string) ($defaults['alias'] ?? ''),
                    'arguments'   => is_array($defaults['arguments'] ?? null) ? array_keys($defaults['arguments']) : [],
                    'options'     => is_array($defaults['options'] ?? null) ? array_keys($defaults['options']) : [],
                    'class'       => $className,
                ];
            } catch (Throwable) {
                continue;
            }
        }

        usort($commands, static fn (array $a, array $b): int => strcmp($a['name'], $b['name']));

        return ToolResult::json([
            'total'    => count($commands),
            'commands' => $commands,
        ]);
    }
}
