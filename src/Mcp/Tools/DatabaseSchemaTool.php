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
 * Inspecte le schéma live de la base de données via MetadataCollector de blitz-php/database.
 */
final class DatabaseSchemaTool implements ToolInterface
{
    public function name(): string
    {
        return 'database-schema';
    }

    public function description(): string
    {
        return 'Inspect live database schema: tables, columns, types, nullability, defaults, indexes, foreign keys, and optional row counts.';
    }

    public function inputSchema(): array
    {
        return [
            'type'       => 'object',
            'properties' => [
                'connection' => [
                    'type'        => 'string',
                    'description' => 'Optional database connection group name (defaults to active connection).',
                ],
                'table' => [
                    'type'        => 'string',
                    'description' => 'Optional table name or substring filter.',
                ],
                'include_row_counts' => [
                    'type'        => 'boolean',
                    'description' => 'Include row counts per table (default: false).',
                ],
            ],
        ];
    }

    public function execute(array $arguments): ToolResult
    {
        if (! function_exists('service')) {
            return ToolResult::error('BlitzPHP service container is not booted in this context.');
        }

        $group         = isset($arguments['connection']) && is_string($arguments['connection']) && $arguments['connection'] !== '' ? $arguments['connection'] : null;
        $tableFilter   = isset($arguments['table']) && is_string($arguments['table']) && $arguments['table'] !== '' ? strtolower($arguments['table']) : null;
        $includeCounts = (bool) ($arguments['include_row_counts'] ?? false);

        try {
            $db     = service('database', $group);
            $tables = $db->listTables();
        } catch (Throwable $e) {
            return ToolResult::error('Unable to inspect database schema: ' . $e->getMessage());
        }

        $schema = [];

        foreach ($tables as $tableName) {
            if ($tableFilter !== null && ! str_contains(strtolower($tableName), $tableFilter)) {
                continue;
            }

            $columns = [];

            try {
                foreach ($db->getColumnData($tableName) as $col) {
                    $columns[] = [
                        'name'           => $col->name ?? null,
                        'type'           => $col->type_name ?? $col->type ?? null,
                        'max_length'     => $col->max_length ?? null,
                        'nullable'       => (bool) ($col->nullable ?? false),
                        'default'        => $col->default ?? null,
                        'primary_key'    => (bool) ($col->primary_key ?? false),
                        'auto_increment' => (bool) ($col->auto_increment ?? false),
                        'comment'        => $col->comment ?? null,
                    ];
                }
            } catch (Throwable) {
                $columns = [];
            }

            $indexes = [];

            try {
                foreach ($db->getIndexData($tableName) as $idx) {
                    $indexes[] = [
                        'name'    => $idx->name ?? null,
                        'type'    => $idx->type ?? null,
                        'columns' => $idx->columns ?? [],
                        'unique'  => (bool) ($idx->unique ?? false),
                        'primary' => (bool) ($idx->primary ?? false),
                    ];
                }
            } catch (Throwable) {
                $indexes = [];
            }

            $foreignKeys = [];

            try {
                foreach ($db->getForeignKeyData($tableName) as $fk) {
                    $foreignKeys[] = [
                        'constraint'     => $fk->constraint_name ?? null,
                        'column'         => $fk->column_name ?? null,
                        'foreign_table'  => $fk->foreign_table_name ?? null,
                        'foreign_column' => $fk->foreign_column_name ?? null,
                        'on_delete'      => $fk->on_delete ?? null,
                        'on_update'      => $fk->on_update ?? null,
                    ];
                }
            } catch (Throwable) {
                // Certains pilotes (ex: SQLite PRAGMA foreign_key_list) peuvent échouer sur certaines tables
                $foreignKeys = [];
            }

            $tableEntry = [
                'columns'      => $columns,
                'indexes'      => $indexes,
                'foreign_keys' => $foreignKeys,
            ];

            if ($includeCounts) {
                try {
                    $prefix = method_exists($db, 'getPrefix') ? (string) $db->getPrefix() : '';
                    $target = $prefix !== '' && str_starts_with($tableName, $prefix)
                        ? substr($tableName, strlen($prefix))
                        : $tableName;
                    $tableEntry['row_count'] = $db->table($target)->count();
                } catch (Throwable) {
                    $tableEntry['row_count'] = null;
                }
            }

            $schema[$tableName] = $tableEntry;
        }

        return ToolResult::json([
            'connection'  => $group ?? 'default',
            'table_count' => count($schema),
            'tables'      => $schema,
        ]);
    }
}
