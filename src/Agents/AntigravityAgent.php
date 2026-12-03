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

final class AntigravityAgent extends AbstractAgent
{
    public function id(): string
    {
        return 'antigravity';
    }

    public function name(): string
    {
        return 'Antigravity';
    }

    public function guidelinesPath(): string
    {
        return 'AGENTS.md';
    }

    public function mcpConfigPath(): string
    {
        return '.mcp.json';
    }

    public function skillsPath(): string
    {
        return '.agents/skills';
    }

    public function detect(string $basePath): bool
    {
        return is_dir($this->resolvePath($basePath, '.agents'))
            || is_file($this->resolvePath($basePath, 'AGENTS.md'));
    }
}
