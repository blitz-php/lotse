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

final class WindsurfAgent extends AbstractAgent
{
    public function id(): string
    {
        return 'windsurf';
    }

    public function name(): string
    {
        return 'Windsurf';
    }

    public function guidelinesPath(): string
    {
        return '.windsurf/rules/blitzphp-lotse.md';
    }

    public function mcpConfigPath(): ?string
    {
        return null;
    }

    public function skillsPath(): string
    {
        return '.windsurf/skills';
    }

    public function detect(string $basePath): bool
    {
        return is_dir($this->resolvePath($basePath, '.windsurf'));
    }
}
