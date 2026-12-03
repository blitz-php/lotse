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

use BlitzPHP\Lotse\Mcp\Server;
use BlitzPHP\Lotse\Mcp\ToolInterface;
use BlitzPHP\Lotse\Mcp\ToolRegistry;
use BlitzPHP\Lotse\Mcp\ToolResult;

use function Kahlan\describe;
use function Kahlan\expect;
use function Kahlan\it;

describe('MCP Server (JSON-RPC 2.0)', function (): void {
    it('gère initialize, notifications/initialized, ping et tools/list', function (): void {
        $registry = new ToolRegistry([
            new class () implements ToolInterface {
                public function name(): string
                {
                    return 'echo-tool';
                }

                public function description(): string
                {
                    return 'Echoes a greeting';
                }

                public function inputSchema(): array
                {
                    return ['type' => 'object', 'properties' => ['msg' => ['type' => 'string']]];
                }

                public function execute(array $arguments): ToolResult
                {
                    echo 'stray-stdout-must-be-suppressed';

                    return ToolResult::text('hello:' . ($arguments['msg'] ?? ''));
                }
            },
        ]);

        $errStream = fopen('php://memory', 'r+b');
        $server    = new Server($registry, 'blitzphp-lotse', '1.0.0', errorStream: $errStream);

        // 1. initialize
        $initRaw = $server->handleMessage(json_encode([
            'jsonrpc' => '2.0',
            'id'      => 1,
            'method'  => 'initialize',
            'params'  => ['protocolVersion' => '2025-03-26'],
        ]));
        $init = json_decode((string) $initRaw, true);
        expect($init['result']['protocolVersion'])->toBe('2025-03-26');
        expect($init['result']['serverInfo']['name'])->toBe('blitzphp-lotse');

        // 2. notification sans id => pas de réponse
        $notif = $server->handleMessage(json_encode([
            'jsonrpc' => '2.0',
            'method'  => 'notifications/initialized',
        ]));
        expect($notif)->toBe(null);

        // 3. ping
        $ping = json_decode((string) $server->handleMessage('{"jsonrpc":"2.0","id":2,"method":"ping"}'), true);
        expect($ping['id'])->toBe(2);
        expect(array_key_exists('result', $ping))->toBe(true);

        // 4. tools/list
        $list = json_decode((string) $server->handleMessage('{"jsonrpc":"2.0","id":3,"method":"tools/list"}'), true);
        expect(count($list['result']['tools']))->toBe(1);
        expect($list['result']['tools'][0]['name'])->toBe('echo-tool');

        // 5. tools/call avec capture d'output parasite
        $call = json_decode((string) $server->handleMessage(json_encode([
            'jsonrpc' => '2.0',
            'id'      => 4,
            'method'  => 'tools/call',
            'params'  => ['name' => 'echo-tool', 'arguments' => ['msg' => 'world']],
        ])), true);
        expect($call['result']['content'][0]['text'])->toBe('hello:world');
        rewind($errStream);
        expect((string) stream_get_contents($errStream))->toContain('Suppressed unexpected stdout output');
        fclose($errStream);
    });

    it('retourne les erreurs JSON-RPC standard (-32700 et -32601)', function (): void {
        $server = new Server(new ToolRegistry());

        $parseErr = json_decode((string) $server->handleMessage('{bad-json'), true);
        expect($parseErr['error']['code'])->toBe(-32700);

        $notFound = json_decode((string) $server->handleMessage('{"jsonrpc":"2.0","id":9,"method":"unknown/op"}'), true);
        expect($notFound['error']['code'])->toBe(-32601);
    });
});
