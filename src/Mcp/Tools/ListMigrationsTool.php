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
use Throwable;

/**
 * Liste le statut des migrations (exécutées vs en attente) en lecture seule stricte.
 * N'instancie jamais History::__construct() afin d'éviter la création implicite de table.
 */
final class ListMigrationsTool implements ToolInterface
{
    public function __construct(private readonly Lotse $lotse)
    {
    }

    public function name(): string
    {
        return 'list-migrations';
    }

    public function description(): string
    {
        return 'List database migrations (ran vs pending) in strict read-only mode without modifying database tables.';
    }

    public function inputSchema(): array
    {
        return [
            'type'       => 'object',
            'properties' => [
                'connection' => [
                    'type'        => 'string',
                    'description' => 'Optional database connection group name.',
                ],
                'namespace' => [
                    'type'        => 'string',
                    'description' => 'Optional namespace filter.',
                ],
            ],
        ];
    }

    public function execute(array $arguments): ToolResult
    {
        $basePath        = $this->lotse->basePath();
        $namespaceFilter = isset($arguments['namespace']) && is_string($arguments['namespace']) && $arguments['namespace'] !== '' ? strtolower($arguments['namespace']) : null;
        $group           = isset($arguments['connection']) && is_string($arguments['connection']) && $arguments['connection'] !== '' ? $arguments['connection'] : null;

        $discovered  = $this->discoverMigrationFiles($basePath);
        $ranMap      = [];
        $tableExists = false;

        if (function_exists('service') && function_exists('config')) {
            try {
                $db              = service('database', $group);
                $migrationsTable = (string) config('migrations.table', 'migrations');
                $tableExists     = $db->tableExists($migrationsTable);

                if ($tableExists) {
                    $rows = $db->table($migrationsTable)->all();

                    foreach ($rows as $row) {
                        $rowArr    = (array) $row;
                        $migration = (string) ($rowArr['migration'] ?? '');
                        $ns        = (string) ($rowArr['namespace'] ?? 'App');
                        if ($migration !== '') {
                            $ranMap[$ns . '::' . $migration] = [
                                'batch' => (int) ($rowArr['batch'] ?? 0),
                                'time'  => $rowArr['time'] ?? null,
                            ];
                            // Fallback sans namespace au cas où le format diffère
                            $ranMap[$migration] = [
                                'batch' => (int) ($rowArr['batch'] ?? 0),
                                'time'  => $rowArr['time'] ?? null,
                            ];
                        }
                    }
                }
            } catch (Throwable) {
                // Base inaccessible : retourner uniquement les fichiers découverts
            }
        }

        $items = [];

        foreach ($discovered as $item) {
            if ($namespaceFilter !== null && ! str_contains(strtolower($item['namespace']), $namespaceFilter)) {
                continue;
            }

            $key    = $item['namespace'] . '::' . $item['migration'];
            $ran    = $ranMap[$key] ?? $ranMap[$item['migration']] ?? null;
            $status = $ran !== null ? 'ran' : 'pending';

            $items[] = [
                'migration' => $item['migration'],
                'namespace' => $item['namespace'],
                'path'      => $item['path'],
                'status'    => $status,
                'batch'     => $ran['batch'] ?? null,
            ];
        }

        return ToolResult::json([
            'migrations_table_exists' => $tableExists,
            'total'                   => count($items),
            'migrations'              => $items,
        ]);
    }

    /**
     * @return list<array{namespace: string, migration: string, path: string}>
     */
    private function discoverMigrationFiles(string $basePath): array
    {
        $files = [];
        $roots = [
            'App' => $basePath . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'Database' . DIRECTORY_SEPARATOR . 'Migrations',
        ];

        foreach (['modules' => '', 'domain' => 'Domain\\'] as $parent => $prefix) {
            $dir = $basePath . DIRECTORY_SEPARATOR . $parent;
            if (! is_dir($dir)) {
                continue;
            }

            foreach (scandir($dir) ?: [] as $sub) {
                if ($sub === '.' || $sub === '..') {
                    continue;
                }
                $migDir = $dir . DIRECTORY_SEPARATOR . $sub . DIRECTORY_SEPARATOR . 'Database' . DIRECTORY_SEPARATOR . 'Migrations';
                if (is_dir($migDir)) {
                    $roots[$prefix . $sub] = $migDir;
                }
            }
        }

        if (function_exists('service')) {
            try {
                $autoloader = service('autoloader');
                $locator    = service('locator');

                foreach (array_keys($autoloader->getNamespace()) as $ns) {
                    foreach ($locator->listNamespaceFiles($ns, '/Database/Migrations/') as $file) {
                        $rel     = str_replace($basePath . DIRECTORY_SEPARATOR, '', $file);
                        $files[] = [
                            'namespace' => rtrim((string) $ns, '\\'),
                            'migration' => basename($file, '.php'),
                            'path'      => str_replace('\\', '/', $rel),
                        ];
                    }
                }
            } catch (Throwable) {
                // Fallback sur les dossiers locaux ci-dessous
            }
        }

        if ($files === []) {
            foreach ($roots as $ns => $dir) {
                if (! is_dir($dir)) {
                    continue;
                }

                foreach (glob($dir . DIRECTORY_SEPARATOR . '*.php') ?: [] as $file) {
                    $rel     = str_replace($basePath . DIRECTORY_SEPARATOR, '', $file);
                    $files[] = [
                        'namespace' => $ns,
                        'migration' => basename($file, '.php'),
                        'path'      => str_replace('\\', '/', $rel),
                    ];
                }
            }
        }

        usort($files, static fn (array $a, array $b): int => strcmp($a['migration'], $b['migration']));

        return $files;
    }
}
