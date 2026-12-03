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

/**
 * Liste uniquement les noms des variables définies dans .env ou .env.example (jamais les valeurs).
 */
final class ListEnvVarsTool implements ToolInterface
{
    public function __construct(private readonly Lotse $lotse)
    {
    }

    public function name(): string
    {
        return 'list-env-vars';
    }

    public function description(): string
    {
        return 'List environment variable names from .env or .env.example (values are NEVER exposed for security).';
    }

    public function inputSchema(): array
    {
        return [
            'type'       => 'object',
            'properties' => [
                'file' => [
                    'type'        => 'string',
                    'enum'        => ['.env', '.env.example'],
                    'description' => 'Target env file to inspect (default: ".env").',
                ],
            ],
        ];
    }

    public function execute(array $arguments): ToolResult
    {
        $filename = isset($arguments['file']) && is_string($arguments['file']) ? $arguments['file'] : '.env';
        if (! in_array($filename, ['.env', '.env.example'], true)) {
            return ToolResult::error('Only ".env" and ".env.example" may be inspected.');
        }

        $path = $this->lotse->basePath($filename);
        if (! is_file($path)) {
            return ToolResult::json([
                'file'      => $filename,
                'exists'    => false,
                'variables' => [],
            ]);
        }

        $lines = file($path, FILE_IGNORE_NEW_LINES);
        if ($lines === false) {
            return ToolResult::error("Unable to read {$filename}.");
        }

        $variables = [];

        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '' || str_starts_with($trimmed, '#')) {
                continue;
            }

            if (str_starts_with($trimmed, 'export ')) {
                $trimmed = trim(substr($trimmed, 7));
            }

            $eqPos = strpos($trimmed, '=');
            if ($eqPos === false) {
                continue;
            }

            $name = trim(substr($trimmed, 0, $eqPos));
            if ($name === '' || preg_match('/^[A-Z0-9_.\-]+$/i', $name) !== 1) {
                continue;
            }

            $rawVal = trim(substr($trimmed, $eqPos + 1));
            $isSet  = $rawVal !== '' && $rawVal !== '""' && $rawVal !== "''" && strtolower($rawVal) !== 'null';

            $variables[$name] = $isSet;
        }

        ksort($variables);

        $items = [];

        foreach ($variables as $name => $hasValue) {
            $items[] = [
                'name'      => $name,
                'has_value' => $hasValue,
            ];
        }

        return ToolResult::json([
            'file'      => $filename,
            'exists'    => true,
            'total'     => count($items),
            'variables' => $items,
        ]);
    }
}
