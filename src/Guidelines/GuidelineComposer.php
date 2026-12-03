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

namespace BlitzPHP\Lotse\Guidelines;

use BlitzPHP\Lotse\Lotse;
use BlitzPHP\Lotse\Roster\DetectedStack;

/**
 * Assemble dynamiquement les guidelines BlitzPHP en fonction de la stack et de la langue.
 */
final class GuidelineComposer
{
    /**
     * Mapping entre packages Composer/NPM détectés et fichiers de guidelines conditionnels.
     *
     * @var array<string, string>
     */
    private const PACKAGE_GUIDELINES = [
        'blitz-php/wolke'           => 'packages/wolke.md',
        'blitz-php/schild'          => 'packages/schild.md',
        'blitz-php/vollmacht'       => 'packages/vollmacht.md',
        'blitz-php/inertia'         => 'packages/inertia.md',
        'blitz-php/queue'           => 'packages/queue.md',
        'blitz-php/tasks'           => 'packages/tasks.md',
        'blitz-php/parametres'      => 'packages/parametres.md',
        'blitz-php/http-client'     => 'packages/http-client.md',
        'blitz-php/socialite'       => 'packages/socialite.md',
        'dimtrovich/blitzphp-htmx'  => 'packages/htmx.md',
        'dimtrovich/blitzphp-vite'  => 'packages/vite.md',
        'dimtrovich/blitzphp-glide' => 'packages/glide.md',
    ];

    public function __construct(private readonly Lotse $lotse)
    {
    }

    public function compose(?DetectedStack $stack = null, ?string $lang = null): string
    {
        $stack ??= $this->lotse->roster()->detect();
        $lang = $this->normalizeLang($lang ?? $this->lotse->lang());

        $sections   = [];
        $sections[] = $this->buildFoundationalHeader($stack, $lang);

        $coreFiles = [
            'lotse-core.md',
            'blitzphp-core.md',
            'routing-controllers.md',
            'database-models.md',
            'validation.md',
            'views-native.md',
            'klinge-cli.md',
            'infrastructure-security.md',
            'coding-conventions.md',
        ];

        if ($stack->hasSpecs || $stack->hasComposerPackage('kahlan/kahlan')) {
            $coreFiles[] = 'testing-kahlan.md';
        }

        foreach ($coreFiles as $relFile) {
            $content = $this->readGuidelineFile($lang, $relFile);
            if ($content !== null) {
                $sections[] = $content;
            }
        }

        foreach (self::PACKAGE_GUIDELINES as $package => $relFile) {
            if ($stack->hasComposerPackage($package)) {
                $content = $this->readGuidelineFile($lang, $relFile);
                if ($content !== null) {
                    $sections[] = $content;
                }
            }
        }

        $customGuidelines = $this->loadProjectCustomGuidelines();
        if ($customGuidelines !== []) {
            $heading    = $lang === 'fr' ? '## Directives personnalisées du projet' : '## Project Custom Guidelines';
            $sections[] = $heading . "\n\n" . implode("\n\n", $customGuidelines);
        }

        return implode("\n\n---\n\n", array_filter($sections, static fn (string $s): bool => trim($s) !== '')) . "\n";
    }

    private function buildFoundationalHeader(DetectedStack $stack, string $lang): string
    {
        $framework = $stack->frameworkVersion ?? '^1.0.14-rc';
        $ecosystem = $stack->ecosystemPackages();

        $lines = [];
        if ($lang === 'fr') {
            $lines[] = '# BlitzPHP Lotse — Contexte et règles du projet';
            $lines[] = '';
            $lines[] = 'Ce projet utilise **BlitzPHP** (`blitz-php/framework` ' . $framework . ') sur **PHP ' . $stack->phpVersion . '**.';
            $lines[] = 'Suivez impérativement les conventions exactes ci-dessous (ne jamais inventer d\'API Laravel inexistantes dans BlitzPHP).';
            $lines[] = '';
            $lines[] = '## Stack détectée';
            $lines[] = '- **Architecture** : `' . $stack->architecture . '`';
            if ($stack->modules !== []) {
                $lines[] = '- **Modules / Domaines** : `' . implode('`, `', $stack->modules) . '`';
            }
            $lines[] = '- **Routage éclaté (`app/Routes/`)** : ' . ($stack->hasRoutesSplit ? 'oui' : 'non');
            $lines[] = '- **Tests Kahlan (`spec/`)** : ' . ($stack->hasSpecs ? 'oui' : 'non');
        } else {
            $lines[] = '# BlitzPHP Lotse — Project Context & Guidelines';
            $lines[] = '';
            $lines[] = 'This project is powered by **BlitzPHP** (`blitz-php/framework` ' . $framework . ') on **PHP ' . $stack->phpVersion . '**.';
            $lines[] = 'Strictly follow the BlitzPHP conventions below (never invent Laravel APIs that do not exist in BlitzPHP).';
            $lines[] = '';
            $lines[] = '## Detected Stack';
            $lines[] = '- **Architecture**: `' . $stack->architecture . '`';
            if ($stack->modules !== []) {
                $lines[] = '- **Modules / Domains**: `' . implode('`, `', $stack->modules) . '`';
            }
            $lines[] = '- **Split routing (`app/Routes/`)**: ' . ($stack->hasRoutesSplit ? 'yes' : 'no');
            $lines[] = '- **Kahlan specs (`spec/`)**: ' . ($stack->hasSpecs ? 'yes' : 'no');
        }

        if ($ecosystem !== []) {
            $pkgList = [];

            foreach ($ecosystem as $name => $version) {
                $pkgList[] = "`{$name}` (`{$version}`)";
            }
            $label   = $lang === 'fr' ? '- **Packages écosystème** : ' : '- **Ecosystem packages**: ';
            $lines[] = $label . implode(', ', $pkgList);
        }

        return implode("\n", $lines);
    }

    private function readGuidelineFile(string $lang, string $relFile): ?string
    {
        $path = $this->lotse->resourcesPath('guidelines/' . $lang . '/' . $relFile);
        if (! is_file($path)) {
            $fallback = $this->lotse->resourcesPath('guidelines/en/' . $relFile);
            $path     = is_file($fallback) ? $fallback : '';
        }

        if ($path === '' || ! is_file($path)) {
            return null;
        }

        $content = file_get_contents($path);

        return $content === false ? null : trim($content);
    }

    /**
     * @return list<string>
     */
    private function loadProjectCustomGuidelines(): array
    {
        $customRel = (string) $this->lotse->config('guidelines.custom_path', '.ai/guidelines');
        $customDir = $this->lotse->basePath($customRel);

        if (! is_dir($customDir)) {
            return [];
        }

        $files = glob($customDir . DIRECTORY_SEPARATOR . '*.md') ?: [];
        sort($files);

        $contents = [];

        foreach ($files as $file) {
            $raw = file_get_contents($file);
            if ($raw !== false && trim($raw) !== '') {
                $contents[] = trim($raw);
            }
        }

        return $contents;
    }

    private function normalizeLang(string $lang): string
    {
        return in_array($lang, ['en', 'fr'], true) ? $lang : 'en';
    }
}
