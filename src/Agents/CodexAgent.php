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

final class CodexAgent extends AbstractAgent
{
    public function id(): string
    {
        return 'codex';
    }

    public function name(): string
    {
        return 'OpenAI Codex';
    }

    public function guidelinesPath(): string
    {
        return 'AGENTS.md';
    }

    public function mcpConfigPath(): string
    {
        return '.codex/config.toml';
    }

    public function skillsPath(): string
    {
        return '.agents/skills';
    }

    public function detect(string $basePath): bool
    {
        return is_dir($this->resolvePath($basePath, '.codex'))
            || is_file($this->resolvePath($basePath, 'AGENTS.md'));
    }

    public function writeMcpConfig(string $basePath, array $mcpServerSpec): string
    {
        $relPath  = $this->mcpConfigPath();
        $fullPath = $this->resolvePath($basePath, $relPath);

        $this->ensureParentDirectory($fullPath);

        $serverName = $mcpServerSpec['serverName'];
        $argsList   = array_map(static fn (string $a): string => '"' . addslashes($a) . '"', $mcpServerSpec['args']);

        $tomlBlock = "[mcp_servers.{$serverName}]\n"
            . 'command = "' . addslashes($mcpServerSpec['command']) . "\"\n"
            . 'args = [' . implode(', ', $argsList) . "]\n";

        $existing = is_file($fullPath) ? (string) file_get_contents($fullPath) : '';

        // Remplacement idempotent de la section [mcp_servers.<name>] si déjà présente
        $sectionPattern = '/^\[mcp_servers\.' . preg_quote($serverName, '/') . '\][^\[]*/m';
        if (preg_match($sectionPattern, $existing) === 1) {
            $updated = (string) preg_replace($sectionPattern, $tomlBlock . "\n", $existing, 1);
            file_put_contents($fullPath, rtrim($updated) . "\n");

            return $relPath;
        }

        $trimmed = rtrim($existing);
        $updated = $trimmed === '' ? $tomlBlock : $trimmed . "\n\n" . $tomlBlock;
        file_put_contents($fullPath, $updated);

        return $relPath;
    }
}
