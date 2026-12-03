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
 * Moteur de recherche documentaire pur PHP (scoring BM25/pondéré) sur fichiers Markdown embarqués.
 */
final class DocSearchEngine
{
    /**
     * @var list<string>
     */
    private const STOP_WORDS = [
        'the', 'and', 'for', 'with', 'that', 'this', 'from', 'into', 'your', 'are', 'was', 'were',
        'les', 'des', 'une', 'pour', 'avec', 'dans', 'par', 'sur', 'est', 'sont', 'qui', 'que',
        'comment', 'how', 'what', 'when', 'use', 'using', 'utiliser',
    ];

    /**
     * @param list<string> $extraPaths
     */
    public function __construct(
        private readonly string $docsRoot,
        private readonly array $extraPaths = [],
        private readonly ?RemoteDocsClient $remoteClient = null,
    ) {
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function search(string $query, string $lang = 'all', ?string $topic = null, int $limit = 5): array
    {
        $limit = max(1, min(15, $limit));
        $query = trim($query);

        if ($query === '') {
            return [];
        }

        $tokens = $this->tokenize($query);
        if ($tokens === []) {
            $tokens = [mb_strtolower($query)];
        }

        $chunks  = $this->loadChunks($lang, $topic);
        $scored  = [];
        $exactLc = mb_strtolower($query);

        foreach ($chunks as $chunk) {
            $score = $this->scoreChunk($chunk, $tokens, $exactLc);
            if ($score > 0.0) {
                $chunk['score']   = round($score, 3);
                $chunk['snippet'] = $this->makeSnippet($chunk['content'], $tokens);
                $chunk['source']  = 'embedded';
                unset($chunk['content']);
                $scored[] = $chunk;
            }
        }

        usort($scored, static fn (array $a, array $b): int => $b['score'] <=> $a['score']);
        $results = array_slice($scored, 0, $limit);

        if (count($results) < $limit && $this->remoteClient?->isConfigured()) {
            $remote = $this->remoteClient->search(
                $query,
                $lang === 'all' ? 'en' : $lang,
                $topic,
                $limit - count($results),
            );
            $results = array_merge($results, $remote);
        }

        return $results;
    }

    /**
     * @return list<array{file: string, title: string, section: string, topic: string, lang: string, content: string}>
     */
    public function loadChunks(string $lang = 'all', ?string $topic = null): array
    {
        $dirs = [];

        if ($lang === 'all') {
            foreach (['en', 'fr'] as $l) {
                $dir = rtrim($this->docsRoot, '\\/') . DIRECTORY_SEPARATOR . $l;
                if (is_dir($dir)) {
                    $dirs[] = [$l, $dir];
                }
            }
        } else {
            $dir = rtrim($this->docsRoot, '\\/') . DIRECTORY_SEPARATOR . $lang;
            if (is_dir($dir)) {
                $dirs[] = [$lang, $dir];
            }
        }

        foreach ($this->extraPaths as $extra) {
            if (is_dir($extra)) {
                $dirs[] = [$lang === 'all' ? 'custom' : $lang, $extra];
            }
        }

        $chunks = [];

        foreach ($dirs as [$chunkLang, $dir]) {
            $files = glob(rtrim($dir, '\\/') . DIRECTORY_SEPARATOR . '*.md') ?: [];
            sort($files);

            foreach ($files as $file) {
                $raw = file_get_contents($file);
                if ($raw === false || trim($raw) === '') {
                    continue;
                }

                $basename  = basename($file, '.md');
                $fileTopic = preg_replace('/^\d+-/', '', $basename) ?: $basename;

                if ($topic !== null && $topic !== '' && ! str_contains(mb_strtolower($fileTopic), mb_strtolower($topic))) {
                    continue;
                }

                foreach ($this->splitMarkdown($raw, $basename, $fileTopic, $chunkLang) as $chunk) {
                    $chunks[] = $chunk;
                }
            }
        }

        return $chunks;
    }

    /**
     * @return list<array{file: string, title: string, section: string, topic: string, lang: string, content: string}>
     */
    private function splitMarkdown(string $markdown, string $file, string $topic, string $lang): array
    {
        $lines    = preg_split("/\r\n|\n|\r/", $markdown) ?: [];
        $docTitle = $file;
        $section  = '';
        $buffer   = [];
        $chunks   = [];
        $inFence  = false;

        foreach ($lines as $line) {
            if (preg_match('/^\s*```/', $line) === 1) {
                $inFence = ! $inFence;
            }

            if (! $inFence && preg_match('/^#\s+(.+)$/', $line, $m) === 1) {
                $docTitle = trim($m[1]);
                if ($buffer !== []) {
                    $chunks[] = [
                        'file'    => $file . '.md',
                        'title'   => $docTitle,
                        'section' => $section !== '' ? $section : $docTitle,
                        'topic'   => $topic,
                        'lang'    => $lang,
                        'content' => trim(implode("\n", $buffer)),
                    ];
                    $buffer = [];
                }
                $section = $docTitle;

                continue;
            }

            if (! $inFence && preg_match('/^#{2,3}\s+(.+)$/', $line, $m) === 1) {
                $text = trim(implode("\n", $buffer));
                if ($text !== '') {
                    $chunks[] = [
                        'file'    => $file . '.md',
                        'title'   => $docTitle,
                        'section' => $section !== '' ? $section : $docTitle,
                        'topic'   => $topic,
                        'lang'    => $lang,
                        'content' => $text,
                    ];
                }
                $section = trim($m[1]);
                $buffer  = [];

                continue;
            }

            $buffer[] = $line;
        }

        $tail = trim(implode("\n", $buffer));
        if ($tail !== '') {
            $chunks[] = [
                'file'    => $file . '.md',
                'title'   => $docTitle,
                'section' => $section !== '' ? $section : $docTitle,
                'topic'   => $topic,
                'lang'    => $lang,
                'content' => $tail,
            ];
        }

        return $chunks;
    }

    /**
     * @param array{file: string, title: string, section: string, topic: string, lang: string, content: string} $chunk
     * @param list<string>                                                                                      $tokens
     */
    private function scoreChunk(array $chunk, array $tokens, string $exactQuery): float
    {
        $titleNorm   = $this->normalize($chunk['title']);
        $sectionNorm = $this->normalize($chunk['section']);
        $topicNorm   = $this->normalize($chunk['topic']);
        $bodyNorm    = $this->normalize($chunk['content']);

        $score       = 0.0;
        $matchedTerm = 0;

        foreach ($tokens as $token) {
            $termScore = 0.0;

            if (str_contains($titleNorm, $token)) {
                $termScore += 4.0;
            }
            if (str_contains($sectionNorm, $token)) {
                $termScore += 3.5;
            }
            if (str_contains($topicNorm, $token)) {
                $termScore += 3.0;
            }

            $bodyCount = substr_count($bodyNorm, $token);
            if ($bodyCount > 0) {
                $termScore += min(4.0, 1.0 + log($bodyCount + 1));
            }

            if ($termScore > 0.0) {
                $matchedTerm++;
                $score += $termScore;
            }
        }

        if ($score === 0.0) {
            return 0.0;
        }

        // Bonus couverture de tous les termes et correspondance exacte
        if ($matchedTerm === count($tokens) && count($tokens) > 1) {
            $score *= 1.35;
        }

        $exactNorm = $this->normalize($exactQuery);
        if ($exactNorm !== '' && (str_contains($sectionNorm, $exactNorm) || str_contains($bodyNorm, $exactNorm))) {
            $score += 3.0;
        }

        return $score;
    }

    /**
     * @return list<string>
     */
    private function tokenize(string $text): array
    {
        $normalized = $this->normalize($text);
        $rawTokens  = preg_split('/[\s,;!?()\[\]{}"\']+/', $normalized) ?: [];

        $tokens = [];

        foreach ($rawTokens as $token) {
            $token = trim($token, '.-_/\\:');
            if (mb_strlen($token) < 2) {
                continue;
            }
            if (in_array($token, self::STOP_WORDS, true)) {
                continue;
            }
            $tokens[] = $token;
        }

        return array_values(array_unique($tokens));
    }

    private function normalize(string $text): string
    {
        $lower = mb_strtolower($text);

        return strtr($lower, [
            'à' => 'a', 'â' => 'a', 'ä' => 'a',
            'é' => 'e', 'è' => 'e', 'ê' => 'e', 'ë' => 'e',
            'î' => 'i', 'ï' => 'i',
            'ô' => 'o', 'ö' => 'o',
            'ù' => 'u', 'û' => 'u', 'ü' => 'u',
            'ç' => 'c',
        ]);
    }

    /**
     * @param list<string> $tokens
     */
    private function makeSnippet(string $content, array $tokens): string
    {
        $maxLength = 1200;
        if (mb_strlen($content) <= $maxLength) {
            return $content;
        }

        $lower = $this->normalize($content);
        $pos   = false;

        foreach ($tokens as $token) {
            $found = mb_strpos($lower, $token);
            if ($found !== false && ($pos === false || $found < $pos)) {
                $pos = $found;
            }
        }

        $start   = $pos === false ? 0 : max(0, $pos - 160);
        $excerpt = mb_substr($content, $start, $maxLength);

        if ($start > 0) {
            $excerpt = '...' . $excerpt;
        }
        if ($start + $maxLength < mb_strlen($content)) {
            $excerpt .= '...';
        }

        return $excerpt;
    }
}
