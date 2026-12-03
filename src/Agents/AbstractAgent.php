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

namespace BlitzPHP\Lotse\Agents;

use BlitzPHP\Lotse\Guidelines\MarkerInjector;

/**
 * Implémentation de base partagée par les pilotes d'agents IA.
 */
abstract class AbstractAgent implements AgentInterface
{
    public function writeGuidelines(string $basePath, string $guidelinesContent, MarkerInjector $injector, string $markerTag): string
    {
        $relPath  = $this->guidelinesPath();
        $fullPath = $this->resolvePath($basePath, $relPath);

        $this->ensureParentDirectory($fullPath);

        $existing = is_file($fullPath) ? (string) file_get_contents($fullPath) : '';
        $updated  = $injector->inject($existing, $guidelinesContent, $markerTag);

        file_put_contents($fullPath, $updated);

        return $relPath;
    }

    public function writeMcpConfig(string $basePath, array $mcpServerSpec): ?string
    {
        $relPath = $this->mcpConfigPath();
        if ($relPath === null) {
            return null;
        }

        $fullPath = $this->resolvePath($basePath, $relPath);
        $this->ensureParentDirectory($fullPath);

        $rootKey = $this->mcpJsonRootKey();
        $data    = [];

        if (is_file($fullPath)) {
            $raw = file_get_contents($fullPath);
            if ($raw !== false && trim($raw) !== '') {
                $decoded = json_decode($raw, true);
                if (is_array($decoded)) {
                    $data = $decoded;
                }
            }
        }

        if (! isset($data[$rootKey]) || ! is_array($data[$rootKey])) {
            $data[$rootKey] = [];
        }

        $entry = [
            'command' => $mcpServerSpec['command'],
            'args'    => $mcpServerSpec['args'],
        ];

        if ($this->includeStdioTypeInMcpEntry()) {
            $entry = array_merge(['type' => 'stdio'], $entry);
        }

        if (! empty($mcpServerSpec['env'])) {
            $entry['env'] = $mcpServerSpec['env'];
        }

        $data[$rootKey][$mcpServerSpec['serverName']] = $entry;

        $encoded = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        file_put_contents($fullPath, ($encoded === false ? '{}' : $encoded) . "\n");

        return $relPath;
    }

    protected function mcpJsonRootKey(): string
    {
        return 'mcpServers';
    }

    protected function includeStdioTypeInMcpEntry(): bool
    {
        return false;
    }

    protected function resolvePath(string $basePath, string $relativePath): string
    {
        return rtrim($basePath, '\\/') . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relativePath);
    }

    protected function ensureParentDirectory(string $filePath): void
    {
        $dir = dirname($filePath);
        if (! is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
    }
}
