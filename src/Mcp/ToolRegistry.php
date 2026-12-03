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

use InvalidArgumentException;

/**
 * Registre des outils exposés par le serveur MCP Lotse.
 */
final class ToolRegistry
{
    /**
     * @var array<string, ToolInterface>
     */
    private array $tools = [];

    /**
     * @param list<ToolInterface> $tools
     * @param list<string>        $exclude
     */
    public function __construct(array $tools = [], private readonly array $exclude = [])
    {
        foreach ($tools as $tool) {
            $this->register($tool);
        }
    }

    public function register(ToolInterface $tool): self
    {
        if ($this->isExcluded($tool)) {
            return $this;
        }

        $this->tools[$tool->name()] = $tool;

        return $this;
    }

    /**
     * @param class-string<ToolInterface>|ToolInterface $tool
     */
    public function registerClassOrInstance(string|ToolInterface $tool): self
    {
        if ($tool instanceof ToolInterface) {
            return $this->register($tool);
        }

        if (! class_exists($tool) || ! is_subclass_of($tool, ToolInterface::class)) {
            throw new InvalidArgumentException("La classe d'outil MCP [{$tool}] doit implémenter " . ToolInterface::class . '.');
        }

        return $this->register(new $tool());
    }

    public function has(string $name): bool
    {
        return isset($this->tools[$name]);
    }

    public function get(string $name): ?ToolInterface
    {
        return $this->tools[$name] ?? null;
    }

    /**
     * @return array<string, ToolInterface>
     */
    public function all(): array
    {
        return $this->tools;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function toMcpToolsList(): array
    {
        $list = [];

        foreach ($this->tools as $tool) {
            $list[] = [
                'name'        => $tool->name(),
                'description' => $tool->description(),
                'inputSchema' => $tool->inputSchema(),
            ];
        }

        return $list;
    }

    private function isExcluded(ToolInterface $tool): bool
    {
        return in_array($tool->name(), $this->exclude, true)
            || in_array($tool::class, $this->exclude, true);
    }
}
