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

namespace BlitzPHP\Lotse\Docs;

/**
 * Client HTTP léger (sans dépendance externe) pour compléter ou repli
 * la recherche documentaire vers une API distante optionnelle.
 */
final class RemoteDocsClient
{
    public function __construct(
        private readonly ?string $endpoint,
        private readonly int $timeout = 5,
    ) {
    }

    public function isConfigured(): bool
    {
        return $this->endpoint !== null && trim($this->endpoint) !== '';
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function search(string $query, string $lang = 'en', ?string $topic = null, int $limit = 5): array
    {
        if (! $this->isConfigured()) {
            return [];
        }

        $params = array_filter([
            'q'     => $query,
            'lang'  => $lang,
            'topic' => $topic,
            'limit' => $limit,
        ], static fn (mixed $v): bool => $v !== null && $v !== '');

        $separator = str_contains((string) $this->endpoint, '?') ? '&' : '?';
        $url       = rtrim((string) $this->endpoint, '/') . $separator . http_build_query($params);

        $context = stream_context_create([
            'http' => [
                'method'        => 'GET',
                'timeout'       => max(1, $this->timeout),
                'ignore_errors' => true,
                'header'        => "Accept: application/json\r\nUser-Agent: BlitzPHP-Lotse/1.0\r\n",
            ],
        ]);

        $raw = @file_get_contents($url, false, $context);
        if ($raw === false || $raw === '') {
            return [];
        }

        $decoded = json_decode($raw, true);
        if (! is_array($decoded)) {
            return [];
        }

        $items = $decoded['results'] ?? $decoded['data'] ?? $decoded;
        if (! is_array($items)) {
            return [];
        }

        $normalized = [];

        foreach ($items as $item) {
            if (! is_array($item)) {
                continue;
            }
            $normalized[] = [
                'title'   => (string) ($item['title'] ?? 'Documentation'),
                'section' => (string) ($item['section'] ?? ''),
                'topic'   => (string) ($item['topic'] ?? 'remote'),
                'lang'    => (string) ($item['lang'] ?? $lang),
                'score'   => (float) ($item['score'] ?? 1.0),
                'snippet' => (string) ($item['snippet'] ?? $item['content'] ?? ''),
                'source'  => 'remote',
                'url'     => isset($item['url']) ? (string) $item['url'] : null,
            ];
        }

        return array_slice($normalized, 0, $limit);
    }
}
