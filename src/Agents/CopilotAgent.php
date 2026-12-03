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

final class CopilotAgent extends AbstractAgent
{
    public function id(): string
    {
        return 'copilot';
    }

    public function name(): string
    {
        return 'GitHub Copilot (VS Code)';
    }

    public function guidelinesPath(): string
    {
        return '.github/copilot-instructions.md';
    }

    public function mcpConfigPath(): string
    {
        return '.vscode/mcp.json';
    }

    public function skillsPath(): string
    {
        return '.github/skills';
    }

    public function detect(string $basePath): bool
    {
        return is_file($this->resolvePath($basePath, '.github/copilot-instructions.md'))
            || is_file($this->resolvePath($basePath, '.vscode/mcp.json'))
            || is_dir($this->resolvePath($basePath, '.vscode'));
    }

    protected function mcpJsonRootKey(): string
    {
        return 'servers';
    }

    protected function includeStdioTypeInMcpEntry(): bool
    {
        return true;
    }
}
