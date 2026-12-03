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

namespace BlitzPHP\Lotse\Mcp;

interface ToolInterface
{
    public function name(): string;

    public function description(): string;

    /**
     * Retourne le JSON Schema des paramètres d'entrée de l'outil.
     *
     * @return array<string, mixed>
     */
    public function inputSchema(): array;

    /**
     * Exécute l'outil avec les arguments fournis par le client MCP.
     *
     * @param array<string, mixed> $arguments
     */
    public function execute(array $arguments): ToolResult;
}
