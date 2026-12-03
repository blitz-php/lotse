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

use BlitzPHP\Lotse\Lotse;
use stdClass;
use Throwable;

/**
 * Serveur MCP (Model Context Protocol) JSON-RPC 2.0 sur stdio, pur PHP.
 */
final class Server
{
    /**
     * @var list<string>
     */
    private const SUPPORTED_PROTOCOL_VERSIONS = [
        '2025-03-26',
        '2024-11-05',
    ];

    /**
     * @var resource
     */
    private $inputStream;

    /**
     * @var resource
     */
    private $outputStream;

    /**
     * @var resource|null
     */
    private $errorStream;

    /**
     * @param resource|null $inputStream
     * @param resource|null $outputStream
     * @param resource|null $errorStream
     */
    public function __construct(
        private readonly ToolRegistry $registry,
        private readonly string $serverName = 'blitzphp-lotse',
        private readonly string $serverVersion = Lotse::VERSION,
        mixed $inputStream = null,
        mixed $outputStream = null,
        mixed $errorStream = null,
    ) {
        $this->inputStream  = $inputStream ?? STDIN;
        $this->outputStream = $outputStream ?? STDOUT;
        $this->errorStream  = $errorStream ?? (defined('STDERR') ? STDERR : null);
    }

    /**
     * Lance la boucle de lecture JSON-RPC 2.0 ligne par ligne.
     */
    public function run(): void
    {
        while (($line = fgets($this->inputStream)) !== false) {
            $trimmed = trim($line);
            if ($trimmed === '') {
                continue;
            }

            $response = $this->handleMessage($trimmed);
            if ($response !== null) {
                fwrite($this->outputStream, $response . "\n");
                fflush($this->outputStream);
            }
        }
    }

    /**
     * Traite un message JSON-RPC 2.0 brut et retourne la réponse JSON (ou null pour une notification).
     */
    public function handleMessage(string $rawLine): ?string
    {
        $cleanLine = (string) preg_replace('/^\xEF\xBB\xBF/', '', $rawLine);
        $request   = json_decode($cleanLine, true);
        if (json_last_error() !== JSON_ERROR_NONE || ! is_array($request)) {
            return $this->encodeError(null, -32700, 'Parse error');
        }

        if (($request['jsonrpc'] ?? null) !== '2.0' || ! isset($request['method']) || ! is_string($request['method'])) {
            return $this->encodeError($request['id'] ?? null, -32600, 'Invalid Request');
        }

        $method = $request['method'];
        $params = is_array($request['params'] ?? null) ? $request['params'] : [];
        $hasId  = array_key_exists('id', $request);
        $id     = $request['id'] ?? null;

        // Les notifications JSON-RPC (sans id) ne doivent jamais recevoir de réponse
        if (! $hasId) {
            return null;
        }

        return match ($method) {
            'initialize' => $this->encodeResult($id, $this->handleInitialize($params)),
            'ping'       => $this->encodeResult($id, new stdClass()),
            'tools/list' => $this->encodeResult($id, ['tools' => $this->registry->toMcpToolsList()]),
            'tools/call' => $this->handleToolsCall($id, $params),
            default      => $this->encodeError($id, -32601, "Method not found: {$method}"),
        };
    }

    /**
     * @param array<string, mixed> $params
     *
     * @return array<string, mixed>
     */
    private function handleInitialize(array $params): array
    {
        $clientVersion = isset($params['protocolVersion']) && is_string($params['protocolVersion'])
            ? $params['protocolVersion']
            : self::SUPPORTED_PROTOCOL_VERSIONS[1];

        $protocolVersion = in_array($clientVersion, self::SUPPORTED_PROTOCOL_VERSIONS, true)
            ? $clientVersion
            : self::SUPPORTED_PROTOCOL_VERSIONS[1];

        return [
            'protocolVersion' => $protocolVersion,
            'capabilities'    => [
                'tools' => [
                    'listChanged' => false,
                ],
            ],
            'serverInfo' => [
                'name'    => $this->serverName,
                'version' => $this->serverVersion,
            ],
        ];
    }

    /**
     * @param array<string, mixed> $params
     */
    private function handleToolsCall(mixed $id, array $params): string
    {
        $name = $params['name'] ?? null;
        if (! is_string($name) || $name === '') {
            return $this->encodeError($id, -32602, 'Invalid params: missing tool name.');
        }

        $tool = $this->registry->get($name);
        if ($tool === null) {
            return $this->encodeError($id, -32602, "Unknown tool: {$name}");
        }

        $arguments = is_array($params['arguments'] ?? null) ? $params['arguments'] : [];

        ob_start();

        try {
            $result = $tool->execute($arguments);
        } catch (Throwable $e) {
            $this->logError("[{$name}] " . $e->getMessage());
            $result = ToolResult::error('Tool execution failed: ' . $e->getMessage());
        } finally {
            if (ob_get_level() > 0) {
                $leaked = ob_get_clean();
                if (is_string($leaked) && $leaked !== '') {
                    $this->logError("[{$name}] Suppressed unexpected stdout output (" . strlen($leaked) . ' bytes).');
                }
            }
        }

        return $this->encodeResult($id, $result->toMcpArray());
    }

    private function encodeResult(mixed $id, mixed $result): string
    {
        return (string) json_encode([
            'jsonrpc' => '2.0',
            'id'      => $id,
            'result'  => $result,
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }

    private function encodeError(mixed $id, int $code, string $message): string
    {
        return (string) json_encode([
            'jsonrpc' => '2.0',
            'id'      => $id,
            'error'   => [
                'code'    => $code,
                'message' => $message,
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }

    private function logError(string $message): void
    {
        if (is_resource($this->errorStream)) {
            fwrite($this->errorStream, '[lotse-mcp] ' . $message . "\n");
        }
    }
}
