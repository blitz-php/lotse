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

use BlitzPHP\Lotse\Roster\PackageRoster;

use function Kahlan\afterEach;
use function Kahlan\beforeEach;
use function Kahlan\describe;
use function Kahlan\expect;
use function Kahlan\it;

describe('PackageRoster', function (): void {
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
        $tempDir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'lotse_roster_' . uniqid('', true);
        mkdir($tempDir, 0777, true);
    });

    afterEach(function () use (&$tempDir, $cleanup): void {
        $cleanup($tempDir);
    });

    it('détecte une architecture standard avec composer.lock et app/Routes', function () use (&$tempDir): void {
        mkdir($tempDir . '/app/Routes', 0777, true);
        mkdir($tempDir . '/spec', 0777, true);
        file_put_contents($tempDir . '/app/Routes/api.php', "<?php\n");
        file_put_contents($tempDir . '/app/Routes/web.php', "<?php\n");

        file_put_contents($tempDir . '/composer.json', json_encode([
            'require' => [
                'php'                 => '^8.2',
                'blitz-php/framework' => '^1.0.14-rc',
                'blitz-php/schild'    => '^1.8',
            ],
            'require-dev' => [
                'kahlan/kahlan' => '^5.2',
            ],
        ]));

        file_put_contents($tempDir . '/composer.lock', json_encode([
            'packages' => [
                ['name' => 'blitz-php/framework', 'version' => '1.0.14-rc'],
                ['name' => 'blitz-php/schild', 'version' => '1.8.2-rc'],
                ['name' => 'blitz-php/wolke', 'version' => '1.2.1-rc'],
            ],
        ]));

        file_put_contents($tempDir . '/package.json', json_encode([
            'dependencies'    => ['vue' => '^3.5.0'],
            'devDependencies' => ['vite' => '^7.0.0'],
        ]));

        $stack = (new PackageRoster($tempDir))->detect();

        expect($stack->architecture)->toBe('standard');
        expect($stack->frameworkVersion)->toBe('1.0.14-rc');
        expect($stack->composerVersion('blitz-php/schild'))->toBe('1.8.2-rc');
        expect($stack->hasComposerPackage('blitz-php/wolke'))->toBe(true);
        expect($stack->hasNpmPackage('vue'))->toBe(true);
        expect($stack->hasSpecs)->toBe(true);
        expect($stack->hasRoutesSplit)->toBe(true);
        expect($stack->routeFiles)->toContain('app/Routes/api.php');
    });

    it('détecte une architecture modulaire avec modules/', function () use (&$tempDir): void {
        mkdir($tempDir . '/modules/Payments/Config', 0777, true);
        mkdir($tempDir . '/modules/Merchants', 0777, true);
        file_put_contents($tempDir . '/modules/Payments/Config/routes.php', "<?php\n");

        $stack = (new PackageRoster($tempDir))->detect();

        expect($stack->architecture)->toBe('modular');
        expect($stack->modules)->toBe(['Merchants', 'Payments']);
        expect($stack->routeFiles)->toContain('modules/Payments/Config/routes.php');
    });

    it('détecte une architecture DDD avec domain/', function () use (&$tempDir): void {
        mkdir($tempDir . '/domain/Stock/Config', 0777, true);
        mkdir($tempDir . '/domain/Ventes', 0777, true);
        file_put_contents($tempDir . '/domain/Stock/Config/routes.php', "<?php\n");

        $stack = (new PackageRoster($tempDir))->detect();

        expect($stack->architecture)->toBe('ddd');
        expect($stack->modules)->toBe(['Stock', 'Ventes']);
        expect($stack->routeFiles)->toContain('domain/Stock/Config/routes.php');
    });
});
