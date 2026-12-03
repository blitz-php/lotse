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

describe('SkillManager', function (): void {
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
        $tempDir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'lotse_skills_' . uniqid('', true);
        mkdir($tempDir, 0777, true);
    });

    afterEach(function () use (&$tempDir, $cleanup): void {
        $cleanup($tempDir);
    });

    it('liste les 15 skills intégrés en anglais et en français', function () use (&$tempDir): void {
        $manager = (new Lotse($tempDir))->skillManager();

        $en = $manager->listBuiltIn('en');
        $fr = $manager->listBuiltIn('fr');

        expect(count($en))->toBe(15);
        expect(count($fr))->toBe(15);
        expect(array_column($en, 'name'))->toContain(
            'blitzphp-core',
            'blitzphp-advanced',
            'blitzphp-api',
            'blitzphp-database',
            'blitzphp-wolke',
            'blitzphp-schild',
            'blitzphp-vollmacht',
            'blitzphp-jobs-tasks',
            'blitzphp-infrastructure',
            'blitzphp-security',
            'blitzphp-utilities',
            'blitzphp-inertia',
            'blitzphp-htmx',
            'blitzphp-vite-vue',
            'blitzphp-testing',
        );
    });

    it('recommande les skills adaptés à la stack et synchronise SKILL.md + references/ vers .agents/skills', function () use (&$tempDir): void {
        mkdir($tempDir . '/modules/Payments', 0777, true);
        file_put_contents($tempDir . '/composer.json', json_encode([
            'require' => [
                'blitz-php/framework' => '^1.0.14-rc',
                'blitz-php/inertia'   => '^0.1.3',
                'blitz-php/schild'    => '^1.8.2-rc',
                'blitz-php/wolke'     => '^1.2.1-rc',
                'blitz-php/queue'     => '^1.0',
            ],
        ]));

        $lotse       = new Lotse($tempDir);
        $recommended = $lotse->skillManager()->recommendForStack($lotse->roster()->detect());

        expect($recommended)->toContain(
            'blitzphp-core',
            'blitzphp-advanced',
            'blitzphp-api',
            'blitzphp-infrastructure',
            'blitzphp-security',
            'blitzphp-utilities',
            'blitzphp-database',
            'blitzphp-wolke',
            'blitzphp-schild',
            'blitzphp-jobs-tasks',
            'blitzphp-inertia',
            'blitzphp-testing',
        );
        expect($recommended)->not->toContain('blitzphp-htmx');

        $synced = $lotse->skillManager()->syncTo($tempDir . '/.agents/skills', 'fr', $recommended);

        expect(count($synced))->toBe(count($recommended));
        expect(is_file($tempDir . '/.agents/skills/blitzphp-inertia/SKILL.md'))->toBe(true);
        expect(is_file($tempDir . '/.agents/skills/blitzphp-core/references/gotchas.md'))->toBe(true);
        expect(is_file($tempDir . '/.agents/skills/blitzphp-core/references/container-facades-contracts.md'))->toBe(true);
        expect(is_file($tempDir . '/.agents/skills/blitzphp-schild/references/authenticators-and-middlewares.md'))->toBe(true);
        expect(is_file($tempDir . '/.agents/skills/blitzphp-infrastructure/references/events.md'))->toBe(true);
        expect(is_file($tempDir . '/.agents/skills/blitzphp-security/references/csrf-cors-headers.md'))->toBe(true);
        expect(is_file($tempDir . '/.agents/skills/blitzphp-utilities/references/utilities-classes.md'))->toBe(true);
    });
});
