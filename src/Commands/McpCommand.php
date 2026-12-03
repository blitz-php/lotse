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

namespace BlitzPHP\Lotse\Commands;

use BlitzPHP\Cli\Console\Command;
use BlitzPHP\Lotse\Lotse;
use BlitzPHP\Lotse\Mcp\Server;

/**
 * Démarre le serveur MCP JSON-RPC 2.0 sur stdio (aucune bannière sur STDOUT).
 */
class McpCommand extends Command
{
    protected string $group       = 'Lotse';
    protected string $service     = 'Service Lotse';
    protected string $name        = 'lotse:mcp';
    protected string $description = 'Démarre le serveur MCP (Model Context Protocol) local de Lotse sur stdio.';
    protected bool $suppress      = true;

    public function handle(): int
    {
        $lotse      = new Lotse();
        $serverName = (string) $lotse->config('mcp.server_name', 'blitzphp-lotse');

        $server = new Server(
            registry: $lotse->toolRegistry(),
            serverName: $serverName,
            serverVersion: Lotse::VERSION,
        );

        $server->run();

        return defined('EXIT_SUCCESS') ? EXIT_SUCCESS : 0;
    }
}
