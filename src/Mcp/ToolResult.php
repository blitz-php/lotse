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

/**
 * Représente le résultat retourné par un outil MCP.
 */
final readonly class ToolResult
{
    public function __construct(
        public string $text,
        public bool $isError = false,
    ) {
    }

    public static function text(string $text, bool $isError = false): self
    {
        return new self($text, $isError);
    }

    public static function json(mixed $data, bool $isError = false): self
    {
        $encoded = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        return new self($encoded === false ? '{}' : $encoded, $isError);
    }

    public static function error(string $message): self
    {
        return new self($message, true);
    }

    /**
     * @return array<string, mixed>
     */
    public function toMcpArray(): array
    {
        $payload = [
            'content' => [
                [
                    'type' => 'text',
                    'text' => $this->text,
                ],
            ],
        ];

        if ($this->isError) {
            $payload['isError'] = true;
        }

        return $payload;
    }
}
