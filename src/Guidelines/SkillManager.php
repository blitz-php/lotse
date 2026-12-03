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
 * Gère la découverte, la recommandation et la synchronisation des Agent Skills.
 */
final class SkillManager
{
    /**
     * Liste canonique des 15 skills intégrés à Lotse.
     *
     * @var list<string>
     */
    public const BUILT_IN_SKILLS = [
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
    ];

    public function __construct(private readonly Lotse $lotse)
    {
    }

    /**
     * Liste les skills intégrés à Lotse pour une langue donnée.
     *
     * @return list<array{name: string, description: string, path: string, source: string}>
     */
    public function listBuiltIn(?string $lang = null): array
    {
        $lang      = in_array($lang ?? $this->lotse->lang(), ['en', 'fr'], true) ? ($lang ?? $this->lotse->lang()) : 'en';
        $skillsDir = $this->lotse->resourcesPath('skills/' . $lang);

        if (! is_dir($skillsDir)) {
            return [];
        }

        return array_values(array_filter(
            $this->scanSkillsDirectory($skillsDir, 'lotse'),
            static fn (array $skill): bool => in_array($skill['name'], self::BUILT_IN_SKILLS, true),
        ));
    }

    /**
     * Liste les skills déjà présents dans le projet (agents + .ai/skills).
     *
     * @return list<array{name: string, description: string, path: string, source: string}>
     */
    public function listProjectSkills(string $basePath): array
    {
        $candidates = [
            '.agents/skills',
            '.claude/skills',
            '.github/skills',
            '.cursor/skills',
            '.windsurf/skills',
            (string) $this->lotse->config('skills.custom_path', '.ai/skills'),
        ];

        $skills = [];
        $seen   = [];

        foreach (array_unique($candidates) as $rel) {
            $dir = rtrim($basePath, '\\/') . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $rel);

            foreach ($this->scanSkillsDirectory($dir, $rel) as $skill) {
                $key = $skill['source'] . ':' . $skill['name'];
                if (! isset($seen[$key])) {
                    $seen[$key] = true;
                    $skills[]   = $skill;
                }
            }
        }

        return $skills;
    }

    /**
     * Recommande la liste des skills pertinents selon la stack détectée.
     *
     * @return list<string>
     */
    public function recommendForStack(DetectedStack $stack): array
    {
        $skills = [
            'blitzphp-core',
            'blitzphp-api',
            'blitzphp-infrastructure',
            'blitzphp-security',
            'blitzphp-utilities',
        ];

        if ($stack->architecture !== 'standard') {
            $skills[] = 'blitzphp-advanced';
        }

        if ($stack->hasComposerPackage('blitz-php/database') || $stack->hasComposerPackage('blitz-php/wolke')) {
            $skills[] = 'blitzphp-database';
        }

        if ($stack->hasComposerPackage('blitz-php/wolke')) {
            $skills[] = 'blitzphp-wolke';
        }

        if ($stack->hasComposerPackage('blitz-php/schild') || $stack->hasComposerPackage('blitz-php/vollmacht')) {
            $skills[] = 'blitzphp-schild';
        }

        if ($stack->hasComposerPackage('blitz-php/vollmacht')) {
            $skills[] = 'blitzphp-vollmacht';
        }

        if ($stack->hasAnyPackage([
            'blitz-php/queue',
            'blitz-php/tasks',
            'blitz-php/parametres',
            'blitz-php/http-client',
            'blitz-php/socialite',
        ])) {
            $skills[] = 'blitzphp-jobs-tasks';
        }

        if ($stack->hasComposerPackage('blitz-php/inertia')) {
            $skills[] = 'blitzphp-inertia';
        }

        if ($stack->hasComposerPackage('dimtrovich/blitzphp-htmx')) {
            $skills[] = 'blitzphp-htmx';
        }

        if ($stack->hasAnyPackage(['dimtrovich/blitzphp-vite', 'dimtrovich/blitzphp-glide', 'vue', 'react', 'svelte'])) {
            $skills[] = 'blitzphp-vite-vue';
        }

        $skills[] = 'blitzphp-testing';

        return array_values(array_unique($skills));
    }

    /**
     * Synchronise les skills sélectionnés vers un répertoire cible (ex: .agents/skills).
     *
     * @param list<string>|null $skillNames Null pour synchroniser tous les skills recommandés
     *
     * @return list<string> Chemins des fichiers SKILL.md synchronisés
     */
    public function syncTo(string $targetDir, ?string $lang = null, ?array $skillNames = null): array
    {
        $lang    = in_array($lang ?? $this->lotse->lang(), ['en', 'fr'], true) ? ($lang ?? $this->lotse->lang()) : 'en';
        $builtIn = $this->listBuiltIn($lang);

        if ($skillNames === null) {
            $skillNames = $this->recommendForStack($this->lotse->roster()->detect());
        }

        $allowed = array_flip($skillNames);
        $synced  = [];

        foreach ($builtIn as $skill) {
            if (! isset($allowed[$skill['name']])) {
                continue;
            }

            $sourceDir = dirname($skill['path']);
            $destDir   = rtrim($targetDir, '\\/') . DIRECTORY_SEPARATOR . $skill['name'];

            $this->copyDirectory($sourceDir, $destDir);
            $synced[] = $destDir . DIRECTORY_SEPARATOR . 'SKILL.md';
        }

        // Copier également les skills personnalisés du projet depuis .ai/skills/
        $customRel = (string) $this->lotse->config('skills.custom_path', '.ai/skills');
        $customDir = $this->lotse->basePath($customRel);
        if (is_dir($customDir) && realpath($customDir) !== realpath($targetDir)) {
            foreach ($this->scanSkillsDirectory($customDir, 'custom') as $customSkill) {
                $destDir = rtrim($targetDir, '\\/') . DIRECTORY_SEPARATOR . $customSkill['name'];
                $this->copyDirectory(dirname($customSkill['path']), $destDir);
                $synced[] = $destDir . DIRECTORY_SEPARATOR . 'SKILL.md';
            }
        }

        return $synced;
    }

    /**
     * @return list<array{name: string, description: string, path: string, source: string}>
     */
    private function scanSkillsDirectory(string $directory, string $source): array
    {
        if (! is_dir($directory)) {
            return [];
        }

        $entries = scandir($directory);
        if ($entries === false) {
            return [];
        }

        $skills = [];

        foreach ($entries as $entry) {
            if ($entry === '.' || $entry === '..' || str_starts_with($entry, '.')) {
                continue;
            }

            $skillFile = $directory . DIRECTORY_SEPARATOR . $entry . DIRECTORY_SEPARATOR . 'SKILL.md';
            if (! is_file($skillFile)) {
                continue;
            }

            $meta     = $this->parseFrontmatter($skillFile);
            $skills[] = [
                'name'        => $meta['name'] !== '' ? $meta['name'] : $entry,
                'description' => $meta['description'],
                'path'        => $skillFile,
                'source'      => $source,
            ];
        }

        usort($skills, static fn (array $a, array $b): int => strcmp($a['name'], $b['name']));

        return $skills;
    }

    /**
     * @return array{name: string, description: string}
     */
    private function parseFrontmatter(string $filePath): array
    {
        $raw = file_get_contents($filePath);
        if ($raw === false) {
            return ['name' => '', 'description' => ''];
        }

        if (preg_match('/^---\s*\R(.*?)\R---/s', $raw, $m) !== 1) {
            return ['name' => '', 'description' => ''];
        }

        $fm   = $m[1];
        $name = '';
        $desc = '';

        if (preg_match('/^name:\s*(.+)$/m', $fm, $nm) === 1) {
            $name = trim($nm[1], " \t\r\n\"'");
        }
        if (preg_match('/^description:\s*(.+)$/m', $fm, $dm) === 1) {
            $desc = trim($dm[1], " \t\r\n\"'");
        }

        return ['name' => $name, 'description' => $desc];
    }

    private function copyDirectory(string $source, string $destination): void
    {
        if (! is_dir($destination)) {
            mkdir($destination, 0777, true);
        }

        foreach (scandir($source) ?: [] as $entry) {
            if ($entry === '.' || $entry === '..') {
                continue;
            }

            $srcPath = $source . DIRECTORY_SEPARATOR . $entry;
            $dstPath = $destination . DIRECTORY_SEPARATOR . $entry;

            if (is_dir($srcPath)) {
                $this->copyDirectory($srcPath, $dstPath);
            } else {
                copy($srcPath, $dstPath);
            }
        }
    }
}
