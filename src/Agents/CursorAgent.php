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

final class CursorAgent extends AbstractAgent
{
    public function id(): string
    {
        return 'cursor';
    }

    public function name(): string
    {
        return 'Cursor';
    }

    public function guidelinesPath(): string
    {
        return '.cursor/rules/blitzphp-lotse.mdc';
    }

    public function mcpConfigPath(): string
    {
        return '.cursor/mcp.json';
    }

    public function skillsPath(): string
    {
        return '.cursor/skills';
    }

    public function detect(string $basePath): bool
    {
        return is_dir($this->resolvePath($basePath, '.cursor'));
    }

    public function writeGuidelines(string $basePath, string $guidelinesContent, MarkerInjector $injector, string $markerTag): string
    {
        $relPath  = $this->guidelinesPath();
        $fullPath = $this->resolvePath($basePath, $relPath);

        $this->ensureParentDirectory($fullPath);

        $frontmatter = "---\n"
            . "description: BlitzPHP Lotse guidelines and ecosystem conventions\n"
            . "alwaysApply: true\n"
            . "---\n\n";

        $existing = is_file($fullPath) ? (string) file_get_contents($fullPath) : $frontmatter;
        $updated  = $injector->inject($existing, $guidelinesContent, $markerTag);

        file_put_contents($fullPath, $updated);

        return $relPath;
    }
}
