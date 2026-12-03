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

use function Kahlan\afterEach;
use function Kahlan\beforeEach;
use function Kahlan\describe;
use function Kahlan\expect;
use function Kahlan\it;

describe('GuidelineComposer', function (): void {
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
        $tempDir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'lotse_guidelines_' . uniqid('', true);
        mkdir($tempDir, 0777, true);
    });

    afterEach(function () use (&$tempDir, $cleanup): void {
        $cleanup($tempDir);
    });

    it('génère uniquement les guidelines des packages réellement installés (EN)', function () use (&$tempDir): void {
        file_put_contents($tempDir . '/composer.json', json_encode([
            'require' => [
                'blitz-php/framework'      => '^1.0.14-rc',
                'blitz-php/wolke'          => '^1.2.1-rc',
                'dimtrovich/blitzphp-htmx' => '^1.0',
            ],
        ]));

        $lotse    = new Lotse($tempDir);
        $composed = $lotse->guidelineComposer()->compose(lang: 'en');

        expect($composed)->toContain('BlitzPHP Lotse — Project Context & Guidelines');
        expect($composed)->toContain('Wolke ORM (`blitz-php/wolke`)');
        expect($composed)->toContain('HTMX Integration (`dimtrovich/blitzphp-htmx`)');
        expect($composed)->not->toContain('Inertia.js (`blitz-php/inertia`)');
        expect($composed)->not->toContain('Vollmacht OAuth2 Server');
    });

    it('génère en français et inclut les directives personnalisées .ai/guidelines/*.md', function () use (&$tempDir): void {
        mkdir($tempDir . '/.ai/guidelines', 0777, true);
        file_put_contents($tempDir . '/.ai/guidelines/domain-rules.md', "### Règle Métier\nToujours tracer les paiements.");
        file_put_contents($tempDir . '/composer.json', json_encode([
            'require' => [
                'blitz-php/framework' => '^1.0.14-rc',
                'blitz-php/schild'    => '^1.8.2-rc',
            ],
        ]));

        $lotse    = new Lotse($tempDir);
        $composed = $lotse->guidelineComposer()->compose(lang: 'fr');

        expect($composed)->toContain('BlitzPHP Lotse — Contexte et règles du projet');
        expect($composed)->toContain('Authentification & Autorisation Schild');
        expect($composed)->toContain('Directives personnalisées du projet');
        expect($composed)->toContain('Toujours tracer les paiements.');
    });
});
