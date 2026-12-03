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

use BlitzPHP\Lotse\Agents\AgentRegistry;
use BlitzPHP\Lotse\Guidelines\MarkerInjector;
use BlitzPHP\Lotse\Lotse;

use function Kahlan\afterEach;
use function Kahlan\beforeEach;
use function Kahlan\describe;
use function Kahlan\expect;
use function Kahlan\it;

describe('Agent Drivers & AgentRegistry', function (): void {
    $tempDir = '';

    $cleanup = static function (string $dir) use (&$cleanup): void {
        if (! is_dir($dir)) {
            return;
        }

        foreach (scandir($dir) ?: [] as $item) {
            if ($item === '.' || $item === '..') {
                continue;
            }
            $path = $dir . DIRECTORY_SEPARATOR . $item;
            is_dir($path) ? $cleanup($path) : unlink($path);
        }
        rmdir($dir);
    };

    beforeEach(function () use (&$tempDir): void {
        $tempDir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'lotse_agents_' . uniqid('', true);
        mkdir($tempDir, 0777, true);
    });

    afterEach(function () use (&$tempDir, $cleanup): void {
        $cleanup($tempDir);
    });

    it('enregistre les 7 agents attendus', function (): void {
        $registry = new AgentRegistry();

        expect($registry->ids())->toBe([
            'antigravity',
            'copilot',
            'claude',
            'cursor',
            'codex',
            'windsurf',
            'junie',
        ]);
    });

    it('génère le frontmatter .mdc pour Cursor et préserve les serveurs MCP existants', function () use (&$tempDir): void {
        $registry = new AgentRegistry();
        $injector = new MarkerInjector();

        $cursor = $registry->get('cursor');
        mkdir($tempDir . '/.cursor', 0777, true);
        file_put_contents($tempDir . '/.cursor/mcp.json', json_encode([
            'mcpServers' => [
                'other-server' => ['command' => 'node', 'args' => ['server.js']],
            ],
        ]));

        $cursor->writeGuidelines($tempDir, '# Cursor BlitzPHP Rules', $injector, Lotse::MARKER_TAG);
        $cursor->writeMcpConfig($tempDir, [
            'serverName' => 'blitzphp-lotse',
            'command'    => 'php',
            'args'       => ['klinge', 'lotse:mcp', '--no-header'],
        ]);

        $mdc = (string) file_get_contents($tempDir . '/.cursor/rules/blitzphp-lotse.mdc');
        expect($mdc)->toContain('alwaysApply: true');
        expect($mdc)->toContain('<blitz-lotse-guidelines>');

        $mcpJson = json_decode((string) file_get_contents($tempDir . '/.cursor/mcp.json'), true);
        expect($mcpJson['mcpServers']['other-server']['command'])->toBe('node');
        expect($mcpJson['mcpServers']['blitzphp-lotse']['args'])->toBe(['klinge', 'lotse:mcp', '--no-header']);
    });

    it('configure Copilot (.vscode/mcp.json avec clé servers + type stdio) et Codex (.codex/config.toml idempotent)', function () use (&$tempDir): void {
        $registry = new AgentRegistry();
        $spec     = [
            'serverName' => 'blitzphp-lotse',
            'command'    => 'php',
            'args'       => ['klinge', 'lotse:mcp', '--no-header'],
        ];

        $registry->get('copilot')->writeMcpConfig($tempDir, $spec);
        $vscodeMcp = json_decode((string) file_get_contents($tempDir . '/.vscode/mcp.json'), true);
        expect($vscodeMcp['servers']['blitzphp-lotse']['type'])->toBe('stdio');
        expect($vscodeMcp['servers']['blitzphp-lotse']['command'])->toBe('php');

        $codex = $registry->get('codex');
        mkdir($tempDir . '/.codex', 0777, true);
        file_put_contents($tempDir . '/.codex/config.toml', "model = \"gpt-5-codex\"\n");

        $codex->writeMcpConfig($tempDir, $spec);
        $codex->writeMcpConfig($tempDir, $spec); // Deuxième appel idempotent

        $toml = (string) file_get_contents($tempDir . '/.codex/config.toml');
        expect($toml)->toContain('model = "gpt-5-codex"');
        expect(substr_count($toml, '[mcp_servers.blitzphp-lotse]'))->toBe(1);
    });
});
