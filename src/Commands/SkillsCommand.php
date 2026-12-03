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

/**
 * Liste et synchronise les Agent Skills BlitzPHP vers les dossiers des agents IA.
 */
class SkillsCommand extends Command
{
    protected string $group       = 'Lotse';
    protected string $service     = 'Service Lotse';
    protected string $name        = 'lotse:skills';
    protected string $description = 'Liste ou synchronise les Agent Skills BlitzPHP (list | sync | add).';

    /**
     * {@inheritDoc}
     */
    protected array $arguments = [
        'action' => ['Action à exécuter : list, sync ou add', 'list'],
        'name'   => ['Nom du skill à ajouter (avec action=add)', ''],
    ];

    /**
     * {@inheritDoc}
     */
    protected array $options = [
        '--lang'  => ['Langue (en ou fr).'],
        '--agent' => ['Agent cible spécifique (sinon agents du manifeste).'],
        '--all'   => ['Synchroniser tous les skills intégrés (au lieu des seuls recommandés).'],
    ];

    public function handle(): int
    {
        $lotse   = new Lotse();
        $manager = $lotse->skillManager();
        $action  = strtolower((string) $this->argument('action', 'list'));
        $langOpt = $this->option('lang');
        $lang    = is_string($langOpt) && in_array($langOpt, ['en', 'fr'], true) ? $langOpt : $lotse->lang();

        if ($action === 'list') {
            $builtIn     = $manager->listBuiltIn($lang);
            $recommended = $manager->recommendForStack($lotse->roster()->detect());

            $rows = [];

            foreach ($builtIn as $skill) {
                $rows[] = [
                    'Skill'       => $skill['name'],
                    'Recommandé'  => in_array($skill['name'], $recommended, true) ? 'oui' : 'non',
                    'Description' => $skill['description'],
                ];
            }

            $this->alert()->info('Skills disponibles (' . strtoupper($lang) . ')');
            $this->table(['Skill', 'Recommandé', 'Description'], $rows);

            return defined('EXIT_SUCCESS') ? EXIT_SUCCESS : 0;
        }

        $manifest = $lotse->readManifest();
        $registry = $lotse->agentRegistry();
        $agentOpt = $this->option('agent');
        $agentIds = [];

        if (is_string($agentOpt) && $agentOpt !== '' && $registry->has($agentOpt)) {
            $agentIds = [strtolower($agentOpt)];
        } elseif (is_array($manifest['agents'] ?? null)) {
            $agentIds = array_values(array_filter($manifest['agents'], static fn (mixed $v): bool => is_string($v) && $registry->has($v)));
        } else {
            $agentIds = ['antigravity'];
        }

        $targetSkills = null;
        if ($action === 'add') {
            $skillName = trim((string) $this->argument('name', ''));
            if ($skillName === '') {
                $this->error('Veuillez préciser le nom du skill : php klinge lotse:skills add <nom>');

                return defined('EXIT_ERROR') ? EXIT_ERROR : 1;
            }
            $targetSkills = [$skillName];
        } elseif ((bool) $this->option('all', false)) {
            $targetSkills = array_map(static fn (array $s): string => $s['name'], $manager->listBuiltIn($lang));
        }

        $syncedCount = 0;
        $seenDirs    = [];

        foreach ($agentIds as $agentId) {
            $skillsRel = $registry->get($agentId)->skillsPath();
            if ($skillsRel === null || isset($seenDirs[$skillsRel])) {
                continue;
            }
            $seenDirs[$skillsRel] = true;
            $synced               = $manager->syncTo($lotse->basePath($skillsRel), $lang, $targetSkills);
            $syncedCount += count($synced);
            $this->info('Synchronisé dans ' . $skillsRel . ' (' . count($synced) . ' skill(s)).');
        }

        if ($syncedCount === 0) {
            $this->warn('Aucun skill synchronisé.');
        } else {
            $this->success('Synchronisation terminée.');
        }

        return defined('EXIT_SUCCESS') ? EXIT_SUCCESS : 0;
    }
}
