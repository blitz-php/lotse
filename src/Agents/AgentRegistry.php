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

use InvalidArgumentException;

/**
 * Registre des pilotes d'agents IA supportés par Lotse.
 */
final class AgentRegistry
{
    /**
     * @var array<string, AgentInterface>
     */
    private array $agents = [];

    public function __construct()
    {
        foreach ([
            new AntigravityAgent(),
            new CopilotAgent(),
            new ClaudeCodeAgent(),
            new CursorAgent(),
            new CodexAgent(),
            new WindsurfAgent(),
            new JunieAgent(),
        ] as $agent) {
            $this->register($agent);
        }
    }

    public function register(AgentInterface $agent): self
    {
        $this->agents[$agent->id()] = $agent;

        return $this;
    }

    public function has(string $id): bool
    {
        return isset($this->agents[strtolower($id)]);
    }

    public function get(string $id): AgentInterface
    {
        $key = strtolower(trim($id));
        if (! isset($this->agents[$key])) {
            throw new InvalidArgumentException("Agent IA inconnu : [{$id}]. Agents supportés : " . implode(', ', $this->ids()));
        }

        return $this->agents[$key];
    }

    /**
     * @return array<string, AgentInterface>
     */
    public function all(): array
    {
        return $this->agents;
    }

    /**
     * @return list<string>
     */
    public function ids(): array
    {
        return array_keys($this->agents);
    }

    /**
     * @return list<string>
     */
    public function detectInstalled(string $basePath): array
    {
        $detected = [];

        foreach ($this->agents as $id => $agent) {
            if ($agent->detect($basePath)) {
                $detected[] = $id;
            }
        }

        return $detected;
    }
}
