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

/**
 * Recherche dans la documentation BlitzPHP embarquée (Markdown EN/FR) et API distante optionnelle.
 */
final class SearchDocsTool implements ToolInterface
{
    public function __construct(private readonly Lotse $lotse)
    {
    }

    public function name(): string
    {
        return 'search-docs';
    }

    public function description(): string
    {
        return 'Search BlitzPHP and ecosystem documentation (framework, Wolke ORM, Schild, Vollmacht, Inertia, HTMX, Vite, Klinge, Kahlan) in English or French.';
    }

    public function inputSchema(): array
    {
        return [
            'type'       => 'object',
            'required'   => ['query'],
            'properties' => [
                'query' => [
                    'type'        => 'string',
                    'description' => 'Search query or symbol name (e.g. "RestController", "setLocale", "auth:vollmacht", "hxFlash").',
                ],
                'lang' => [
                    'type'        => 'string',
                    'enum'        => ['all', 'en', 'fr'],
                    'description' => 'Language filter ("en", "fr", or "all").',
                ],
                'topic' => [
                    'type'        => 'string',
                    'description' => 'Optional topic filter (e.g. "routing", "wolke", "schild", "frontend", "testing").',
                ],
                'limit' => [
                    'type'        => 'integer',
                    'description' => 'Maximum number of results (default: 5, max: 15).',
                ],
            ],
        ];
    }

    public function execute(array $arguments): ToolResult
    {
        $query = isset($arguments['query']) && is_string($arguments['query']) ? trim($arguments['query']) : '';
        if ($query === '') {
            return ToolResult::error('Missing or empty "query" parameter.');
        }

        $lang = isset($arguments['lang']) && is_string($arguments['lang']) && in_array($arguments['lang'], ['all', 'en', 'fr'], true)
            ? $arguments['lang']
            : 'all';
        $topic = isset($arguments['topic']) && is_string($arguments['topic']) ? trim($arguments['topic']) : null;
        $limit = isset($arguments['limit']) && is_numeric($arguments['limit']) ? (int) $arguments['limit'] : 5;

        $results = $this->lotse->docSearchEngine()->search($query, $lang, $topic, $limit);

        return ToolResult::json([
            'query'   => $query,
            'lang'    => $lang,
            'total'   => count($results),
            'results' => $results,
        ]);
    }
}
