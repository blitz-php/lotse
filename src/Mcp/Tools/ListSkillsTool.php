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
use stdClass;

/**
 * Liste les Agent Skills intégrés à Lotse et les skills installés localement dans le projet.
 */
final class ListSkillsTool implements ToolInterface
{
    public function __construct(private readonly Lotse $lotse)
    {
    }

    public function name(): string
    {
        return 'list-skills';
    }

    public function description(): string
    {
        return 'List available Lotse built-in skills and project-installed skills (.agents/skills, .claude/skills, .github/skills, .ai/skills).';
    }

    public function inputSchema(): array
    {
        return [
            'type'       => 'object',
            'properties' => new stdClass(),
        ];
    }

    public function execute(array $arguments): ToolResult
    {
        $manager     = $this->lotse->skillManager();
        $lang        = $this->lotse->lang();
        $stack       = $this->lotse->roster()->detect();
        $recommended = $manager->recommendForStack($stack);

        return ToolResult::json([
            'lang'        => $lang,
            'recommended' => $recommended,
            'built_in'    => $manager->listBuiltIn($lang),
            'project'     => $manager->listProjectSkills($this->lotse->basePath()),
        ]);
    }
}
