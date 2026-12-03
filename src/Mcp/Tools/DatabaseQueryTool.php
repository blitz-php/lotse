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

use BlitzPHP\Database\Utils;
use BlitzPHP\Lotse\Lotse;
use BlitzPHP\Lotse\Mcp\ToolInterface;
use BlitzPHP\Lotse\Mcp\ToolResult;
use Throwable;

/**
 * Exécute des requêtes SQL strictement en lecture seule sur la base de données.
 */
final class DatabaseQueryTool implements ToolInterface
{
    /**
     * @var list<string>
     */
    private const ALLOWED_PREFIXES = ['SELECT', 'SHOW', 'DESCRIBE', 'DESC', 'EXPLAIN', 'PRAGMA'];

    private const FORBIDDEN_PATTERN = '/\b(INSERT|UPDATE|DELETE|DROP|ALTER|CREATE|TRUNCATE|REPLACE|GRANT|REVOKE|LOCK|UNLOCK|ATTACH|DETACH|VACUUM|REINDEX|MERGE|CALL|EXECUTE|LOAD|COPY|RENAME|SET)\b|\bINTO\s+(OUTFILE|DUMPFILE)\b/i';

    public function __construct(private readonly Lotse $lotse)
    {
    }

    public function name(): string
    {
        return 'database-query';
    }

    public function description(): string
    {
        return 'Execute a strictly read-only SQL query (SELECT, SHOW, DESCRIBE, EXPLAIN, PRAGMA) against the BlitzPHP database.';
    }

    public function inputSchema(): array
    {
        return [
            'type'       => 'object',
            'required'   => ['query'],
            'properties' => [
                'query' => [
                    'type'        => 'string',
                    'description' => 'Read-only SQL statement (SELECT, SHOW, DESCRIBE, EXPLAIN, or PRAGMA).',
                ],
                'connection' => [
                    'type'        => 'string',
                    'description' => 'Optional database connection group name.',
                ],
                'limit' => [
                    'type'        => 'integer',
                    'description' => 'Maximum number of rows to return (capped by config).',
                ],
            ],
        ];
    }

    public function execute(array $arguments): ToolResult
    {
        $query = $arguments['query'] ?? null;
        if (! is_string($query) || trim($query) === '') {
            return ToolResult::error('Missing or empty "query" parameter.');
        }

        if (! $this->isStrictlyReadOnly($query, $reason)) {
            return ToolResult::error('Query rejected by read-only security guard: ' . $reason);
        }

        if (! function_exists('service')) {
            return ToolResult::error('BlitzPHP database service is not booted in this context.');
        }

        $group   = isset($arguments['connection']) && is_string($arguments['connection']) && $arguments['connection'] !== '' ? $arguments['connection'] : null;
        $maxRows = (int) $this->lotse->config('mcp.query_max_rows', 100);
        $limit   = isset($arguments['limit']) && is_numeric($arguments['limit'])
            ? max(1, min($maxRows, (int) $arguments['limit']))
            : $maxRows;

        try {
            $db     = service('database', $group);
            $result = $db->query($query);
            $rows   = $result->resultArray();
        } catch (Throwable $e) {
            return ToolResult::error('SQL execution failed: ' . $e->getMessage());
        }

        $total     = count($rows);
        $truncated = $total > $limit;

        return ToolResult::json([
            'connection' => $group ?? 'default',
            'total_rows' => $total,
            'returned'   => min($total, $limit),
            'truncated'  => $truncated,
            'rows'       => array_slice($rows, 0, $limit),
        ]);
    }

    /**
     * Valide qu'une requête SQL est strictement en lecture seule (instruction unique).
     */
    public function isStrictlyReadOnly(string $sql, ?string &$reason = null): bool
    {
        // Supprimer les commentaires SQL (/* ... */ et -- ...)
        $stripped = (string) preg_replace('/\/\*.*?\*\//s', ' ', $sql);
        $stripped = (string) preg_replace('/--[^\r\n]*/', ' ', $stripped);
        $stripped = trim($stripped);

        if ($stripped === '') {
            $reason = 'Empty SQL statement.';

            return false;
        }

        // Retirer les chaînes littérales avant de détecter les points-virgules multiples ou mots-clés dangereux
        $withoutStrings = (string) preg_replace("/'(?:''|[^'])*'|\"(?:\"\"|[^\"])*\"/", "''", $stripped);
        $trimmedEnd     = rtrim($withoutStrings, "; \t\n\r\0\x0B");

        if (str_contains($trimmedEnd, ';')) {
            $reason = 'Multiple SQL statements are not allowed.';

            return false;
        }

        if (! preg_match('/^([a-zA-Z]+)/', ltrim($withoutStrings), $matches)) {
            $reason = 'Could not determine SQL statement type.';

            return false;
        }

        $keyword = strtoupper($matches[1]);
        if (! in_array($keyword, self::ALLOWED_PREFIXES, true)) {
            $reason = "Statement [{$keyword}] is not in read-only allowlist (" . implode(', ', self::ALLOWED_PREFIXES) . ').';

            return false;
        }

        if (preg_match(self::FORBIDDEN_PATTERN, $withoutStrings, $forbidden)) {
            $reason = 'Forbidden write/DDL keyword detected: ' . strtoupper($forbidden[0]) . '.';

            return false;
        }

        if (class_exists(Utils::class) && Utils::isWritableSql($stripped)) {
            $reason = 'BlitzPHP Database Utils detected a writable SQL statement.';

            return false;
        }

        return true;
    }
}
