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
use Throwable;

/**
 * Évalue du code PHP dans le contexte local BlitzPHP (strictement désactivé en production).
 */
final class TinkerTool implements ToolInterface
{
    public function __construct(private readonly Lotse $lotse)
    {
    }

    public function name(): string
    {
        return 'tinker';
    }

    public function description(): string
    {
        return 'Execute PHP snippets in the local BlitzPHP context for quick debugging (disabled by default and strictly blocked in production).';
    }

    public function inputSchema(): array
    {
        return [
            'type'       => 'object',
            'required'   => ['code'],
            'properties' => [
                'code' => [
                    'type'        => 'string',
                    'description' => 'PHP code to evaluate (without opening <?php tag).',
                ],
            ],
        ];
    }

    public function execute(array $arguments): ToolResult
    {
        $env = defined('ENVIRONMENT') ? strtolower((string) ENVIRONMENT) : strtolower((string) (getenv('ENVIRONMENT') ?: ''));
        if ($env === 'production' || $env === 'prod') {
            return ToolResult::error('Tinker tool is strictly disabled in production environment.');
        }

        if (! (bool) $this->lotse->config('mcp.allow_tinker', false)) {
            return ToolResult::error('Tinker tool is disabled. Set mcp.allow_tinker=true in app/Config/lotse.php or LOTSE_ALLOW_TINKER=true in local dev to enable it.');
        }

        $code = $arguments['code'] ?? null;
        if (! is_string($code) || trim($code) === '') {
            return ToolResult::error('Missing or empty "code" parameter.');
        }

        $normalized = ltrim($code);
        if (str_starts_with($normalized, '<?php')) {
            $normalized = substr($normalized, 5);
        }

        if (! str_contains($normalized, 'return ') && ! str_contains($normalized, ';')) {
            $normalized = 'return ' . $normalized . ';';
        }

        $runner = static fn (string $__code): mixed => eval($__code);

        ob_start();

        try {
            $returnValue = $runner($normalized);
            $output      = (string) ob_get_clean();

            return ToolResult::json([
                'output' => $output,
                'result' => $this->formatValue($returnValue),
            ]);
        } catch (Throwable $e) {
            if (ob_get_level() > 0) {
                ob_end_clean();
            }

            return ToolResult::error($e::class . ': ' . $e->getMessage());
        }
    }

    private function formatValue(mixed $value): mixed
    {
        if (is_scalar($value) || $value === null) {
            return $value;
        }

        if (is_array($value)) {
            return array_map($this->formatValue(...), $value);
        }

        if (is_object($value)) {
            if (method_exists($value, 'toArray')) {
                return ['__class' => $value::class, 'data' => $value->toArray()];
            }

            return ['__class' => $value::class];
        }

        return get_debug_type($value);
    }
}
