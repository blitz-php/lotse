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

final class ClaudeCodeAgent extends AbstractAgent
{
    public function id(): string
    {
        return 'claude';
    }

    public function name(): string
    {
        return 'Claude Code';
    }

    public function guidelinesPath(): string
    {
        return 'CLAUDE.md';
    }

    public function mcpConfigPath(): string
    {
        return '.mcp.json';
    }

    public function skillsPath(): string
    {
        return '.claude/skills';
    }

    public function detect(string $basePath): bool
    {
        return is_file($this->resolvePath($basePath, 'CLAUDE.md'))
            || is_dir($this->resolvePath($basePath, '.claude'))
            || is_file($this->resolvePath($basePath, '.mcp.json'));
    }
}
