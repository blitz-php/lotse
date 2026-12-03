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
 * Lit les entrées de journaux (Monolog / PHP error_log) dans storage/logs/.
 */
final class ReadLogsTool implements ToolInterface
{
    public function __construct(private readonly Lotse $lotse)
    {
    }

    public function name(): string
    {
        return 'read-logs';
    }

    public function description(): string
    {
        return 'Read recent BlitzPHP application log entries or extract the latest error/exception stack trace from storage/logs/.';
    }

    public function inputSchema(): array
    {
        return [
            'type'       => 'object',
            'properties' => [
                'lines' => [
                    'type'        => 'integer',
                    'description' => 'Maximum number of log entries to return (default: 50, max: 200).',
                ],
                'level' => [
                    'type'        => 'string',
                    'description' => 'Filter entries by log level (e.g. ERROR, CRITICAL, WARNING, INFO).',
                ],
                'last_error_only' => [
                    'type'        => 'boolean',
                    'description' => 'Return only the most recent error/critical/emergency entry (default: false).',
                ],
                'file' => [
                    'type'        => 'string',
                    'description' => 'Optional specific log filename inside storage/logs/.',
                ],
            ],
        ];
    }

    public function execute(array $arguments): ToolResult
    {
        $logDir = $this->resolveLogDirectory();
        if (! is_dir($logDir)) {
            return ToolResult::json([
                'directory' => $logDir,
                'files'     => [],
                'entries'   => [],
                'note'      => 'Log directory does not exist yet.',
            ]);
        }

        $availableFiles = $this->listLogFiles($logDir);
        if ($availableFiles === []) {
            return ToolResult::json([
                'directory' => $logDir,
                'files'     => [],
                'entries'   => [],
                'note'      => 'No log files found.',
            ]);
        }

        $requestedFile = isset($arguments['file']) && is_string($arguments['file']) ? basename(trim($arguments['file'])) : '';
        $targetFile    = $requestedFile !== '' ? $logDir . DIRECTORY_SEPARATOR . $requestedFile : $availableFiles[0];

        if (! is_file($targetFile)) {
            return ToolResult::error("Log file [{$requestedFile}] not found in logs directory.");
        }

        $content = file_get_contents($targetFile);
        if ($content === false) {
            return ToolResult::error('Unable to read log file.');
        }

        $entries = $this->parseEntries($content);

        $levelFilter = isset($arguments['level']) && is_string($arguments['level']) && $arguments['level'] !== ''
            ? strtoupper(trim($arguments['level']))
            : null;
        $lastErrorOnly = (bool) ($arguments['last_error_only'] ?? false);

        if ($lastErrorOnly) {
            $errorLevels = ['EMERGENCY', 'ALERT', 'CRITICAL', 'ERROR'];
            $errors      = array_values(array_filter(
                $entries,
                static fn (array $e): bool => in_array($e['level'], $errorLevels, true),
            ));

            $latest = $errors === [] ? null : end($errors);

            return ToolResult::json([
                'file'       => basename($targetFile),
                'last_error' => $latest,
            ]);
        }

        if ($levelFilter !== null) {
            $entries = array_values(array_filter(
                $entries,
                static fn (array $e): bool => $e['level'] === $levelFilter,
            ));
        }

        $defaultMax = (int) $this->lotse->config('mcp.log_max_entries', 50);
        $limit      = isset($arguments['lines']) && is_numeric($arguments['lines'])
            ? max(1, min(200, (int) $arguments['lines']))
            : $defaultMax;

        $total   = count($entries);
        $entries = array_slice($entries, -$limit);

        return ToolResult::json([
            'file'            => basename($targetFile),
            'available_files' => array_map('basename', $availableFiles),
            'total_matched'   => $total,
            'returned'        => count($entries),
            'entries'         => $entries,
        ]);
    }

    private function resolveLogDirectory(): string
    {
        if (function_exists('config')) {
            $configured = config('log.handlers.file.path', null);
            if (is_string($configured) && $configured !== '') {
                return rtrim($configured, '\\/');
            }
        }

        if (defined('LOG_PATH')) {
            return rtrim((string) LOG_PATH, '\\/');
        }

        return $this->lotse->basePath('storage/logs');
    }

    /**
     * @return list<string>
     */
    private function listLogFiles(string $logDir): array
    {
        $files = [];

        foreach (scandir($logDir) ?: [] as $entry) {
            if ($entry === '.' || $entry === '..' || str_starts_with($entry, '.')) {
                continue;
            }
            $full = $logDir . DIRECTORY_SEPARATOR . $entry;
            if (is_file($full) && (str_ends_with($entry, '.log') || $entry === 'blitz-logs')) {
                $files[] = $full;
            }
        }

        usort($files, static fn (string $a, string $b): int => (int) filemtime($b) <=> (int) filemtime($a));

        return $files;
    }

    /**
     * Parse les entrées Monolog (`[YYYY-MM-DD HH:MM:SS] channel.LEVEL: message`) avec traces multi-lignes.
     *
     * @return list<array{timestamp: string, channel: string, level: string, message: string}>
     */
    public function parseEntries(string $content): array
    {
        $lines   = preg_split("/\r\n|\n|\r/", $content) ?: [];
        $entries = [];
        $current = null;

        foreach ($lines as $line) {
            if (preg_match('/^\[(\d{4}-\d{2}-\d{2}[^\]]*)\]\s+([^\.\s]+)\.([A-Z]+):\s*(.*)$/', $line, $m) === 1) {
                if ($current !== null) {
                    $current['message'] = trim($current['message']);
                    $entries[]          = $current;
                }
                $current = [
                    'timestamp' => $m[1],
                    'channel'   => $m[2],
                    'level'     => strtoupper($m[3]),
                    'message'   => $m[4],
                ];
            } elseif ($current !== null) {
                $current['message'] .= "\n" . $line;
            } elseif (trim($line) !== '') {
                $entries[] = [
                    'timestamp' => '',
                    'channel'   => 'raw',
                    'level'     => 'INFO',
                    'message'   => $line,
                ];
            }
        }

        if ($current !== null) {
            $current['message'] = trim($current['message']);
            $entries[]          = $current;
        }

        return $entries;
    }
}
