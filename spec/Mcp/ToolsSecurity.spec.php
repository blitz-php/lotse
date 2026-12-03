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

use BlitzPHP\Lotse\Lotse;
use BlitzPHP\Lotse\Mcp\Tools\ApplicationInfoTool;
use BlitzPHP\Lotse\Mcp\Tools\DatabaseQueryTool;
use BlitzPHP\Lotse\Mcp\Tools\GetConfigTool;
use BlitzPHP\Lotse\Mcp\Tools\ListEnvVarsTool;
use BlitzPHP\Lotse\Mcp\Tools\ListSkillsTool;
use BlitzPHP\Lotse\Mcp\Tools\ReadLogsTool;
use BlitzPHP\Lotse\Mcp\Tools\SearchDocsTool;
use BlitzPHP\Lotse\Mcp\Tools\TinkerTool;

use function Kahlan\afterEach;
use function Kahlan\beforeEach;
use function Kahlan\describe;
use function Kahlan\expect;
use function Kahlan\it;

describe('MCP Tools & Security Guards', function (): void {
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
        $tempDir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'lotse_tools_' . uniqid('', true);
        mkdir($tempDir, 0777, true);
    });

    afterEach(function () use (&$tempDir, $cleanup): void {
        $cleanup($tempDir);
    });

    it('DatabaseQueryTool bloque toute écriture, DDL ou multi-requête', function () use (&$tempDir): void {
        $tool = new DatabaseQueryTool(new Lotse($tempDir));

        expect($tool->isStrictlyReadOnly('SELECT id, name FROM users WHERE status = "delete"'))->toBe(true);
        expect($tool->isStrictlyReadOnly('SHOW TABLES'))->toBe(true);
        expect($tool->isStrictlyReadOnly('EXPLAIN SELECT * FROM orders'))->toBe(true);

        expect($tool->isStrictlyReadOnly('DELETE FROM users'))->toBe(false);
        expect($tool->isStrictlyReadOnly('INSERT INTO users VALUES (1)'))->toBe(false);
        expect($tool->isStrictlyReadOnly('UPDATE users SET role = "admin"'))->toBe(false);
        expect($tool->isStrictlyReadOnly('DROP TABLE users'))->toBe(false);
        expect($tool->isStrictlyReadOnly('SELECT 1; DROP TABLE users'))->toBe(false);
        expect($tool->isStrictlyReadOnly('/* innocent */ DELETE FROM logs'))->toBe(false);
    });

    it('GetConfigTool masque récursivement toutes les clés sensibles', function () use (&$tempDir): void {
        $tool     = new GetConfigTool(new Lotse($tempDir));
        $redacted = $tool->redact([
            'host'     => '127.0.0.1',
            'password' => 'super-secret-pass',
            'nested'   => [
                'api_key'     => 'sk_live_12345',
                'jwt_secret'  => 'abc',
                'public_name' => 'BlitzApp',
            ],
        ]);

        expect($redacted['host'])->toBe('127.0.0.1');
        expect($redacted['password'])->toBe('***REDACTED***');
        expect($redacted['nested']['api_key'])->toBe('***REDACTED***');
        expect($redacted['nested']['jwt_secret'])->toBe('***REDACTED***');
        expect($redacted['nested']['public_name'])->toBe('BlitzApp');
    });

    it('ListEnvVarsTool n\'expose jamais les valeurs des variables .env', function () use (&$tempDir): void {
        file_put_contents($tempDir . '/.env', "APP_NAME=\"SimplePay\"\nDB_PASSWORD=\"UltraSecret99\"\nEMPTY_VAR=\n");

        $tool   = new ListEnvVarsTool(new Lotse($tempDir));
        $result = $tool->execute(['file' => '.env']);

        expect($result->isError)->toBe(false);
        expect($result->text)->toContain('APP_NAME');
        expect($result->text)->toContain('DB_PASSWORD');
        expect($result->text)->toContain('EMPTY_VAR');
        expect($result->text)->not->toContain('UltraSecret99');
        expect($result->text)->not->toContain('SimplePay');
    });

    it('ReadLogsTool parse les logs Monolog et extrait last_error_only', function () use (&$tempDir): void {
        mkdir($tempDir . '/storage/logs', 0777, true);
        file_put_contents($tempDir . '/storage/logs/application-2026-12-03.log', implode("\n", [
            '[2026-12-03 10:00:00] klinge.INFO: Server started',
            '[2026-12-03 10:05:00] app.ERROR: Payment gateway timeout',
            '#0 /app/Services/Pay.php(42): send()',
            '[2026-12-03 10:06:00] app.INFO: Healthcheck ok',
        ]));

        $tool   = new ReadLogsTool(new Lotse($tempDir));
        $result = $tool->execute(['last_error_only' => true]);
        $data   = json_decode($result->text, true);

        expect($result->isError)->toBe(false);
        expect($data['last_error']['level'])->toBe('ERROR');
        expect($data['last_error']['message'])->toContain('Payment gateway timeout');
        expect($data['last_error']['message'])->toContain('#0 /app/Services/Pay.php(42)');
    });

    it('TinkerTool refuse l\'exécution lorsqu\'il est désactivé par défaut', function () use (&$tempDir): void {
        $tool   = new TinkerTool(new Lotse($tempDir));
        $result = $tool->execute(['code' => '1 + 1']);

        expect($result->isError)->toBe(true);
        expect($result->text)->toContain('disabled');
    });

    it('ApplicationInfoTool, SearchDocsTool et ListSkillsTool répondent proprement', function () use (&$tempDir): void {
        file_put_contents($tempDir . '/composer.json', json_encode([
            'require' => ['blitz-php/framework' => '^1.0.14-rc'],
        ]));

        $lotse = new Lotse($tempDir);

        $info = json_decode((string) (new ApplicationInfoTool($lotse))->execute([])->text, true);
        expect($info['framework_version'])->toBe('^1.0.14-rc');

        $docs = json_decode((string) (new SearchDocsTool($lotse))->execute(['query' => 'RestController'])->text, true);
        expect($docs['total'])->toBeGreaterThan(0);

        $skills = json_decode((string) (new ListSkillsTool($lotse))->execute([])->text, true);
        expect(count($skills['built_in']))->toBe(15);
    });
});
