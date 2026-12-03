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
 * Met à jour les guidelines et Agent Skills sans écraser les personnalisations utilisateur.
 */
class UpdateCommand extends Command
{
    protected string $group       = 'Lotse';
    protected string $service     = 'Service Lotse';
    protected string $name        = 'lotse:update';
    protected string $description = 'Met à jour les guidelines et skills Lotse selon la stack actuelle du projet.';

    /**
     * {@inheritDoc}
     */
    protected array $options = [
        '--lang'   => ['Forcer la langue (en ou fr).'],
        '--agents' => ['Forcer la liste des agents (séparés par des virgules).'],
    ];

    public function handle(): int
    {
        $lotse    = new Lotse();
        $manifest = $lotse->readManifest();
        $registry = $lotse->agentRegistry();

        $agentsOpt = $this->option('agents');
        $agents    = [];

        if (is_string($agentsOpt) && trim($agentsOpt) !== '') {
            $agents = array_values(array_intersect(
                array_map(static fn (string $v): string => strtolower(trim($v)), explode(',', $agentsOpt)),
                $registry->ids(),
            ));
        } elseif (is_array($manifest['agents'] ?? null)) {
            $agents = array_values(array_filter($manifest['agents'], static fn (mixed $v): bool => is_string($v) && $registry->has($v)));
        } else {
            $agents = $registry->detectInstalled($lotse->basePath());
        }

        if ($agents === []) {
            $this->warn('Aucun manifeste lotse.json ou agent configuré trouvé. Lancez d\'abord : php klinge lotse:install');

            return defined('EXIT_ERROR') ? EXIT_ERROR : 1;
        }

        $langOpt = $this->option('lang');
        $lang    = is_string($langOpt) && in_array($langOpt, ['en', 'fr'], true)
            ? $langOpt
            : $lotse->lang();

        $stack            = $lotse->roster()->detect();
        $enableGuidelines = (bool) ($manifest['guidelines'] ?? true);
        $enableSkills     = ($manifest['skills'] ?? true) !== false && ($manifest['skills'] ?? []) !== [];

        if ($enableGuidelines) {
            $guidelines = $lotse->guidelineComposer()->compose($stack, $lang);
            $injector   = $lotse->markerInjector();
            $markerTag  = (string) $lotse->config('guidelines.marker', Lotse::MARKER_TAG);

            $seenPaths = [];

            foreach ($agents as $agentId) {
                $agent = $registry->get($agentId);
                $rel   = $agent->guidelinesPath();
                if (isset($seenPaths[$rel])) {
                    continue;
                }
                $seenPaths[$rel] = true;
                $agent->writeGuidelines($lotse->basePath(), $guidelines, $injector, $markerTag);
            }
        }

        $recommended = $lotse->skillManager()->recommendForStack($stack);
        if ($enableSkills) {
            $seenSkillDirs = [];

            foreach ($agents as $agentId) {
                $agent     = $registry->get($agentId);
                $skillsRel = $agent->skillsPath();
                if ($skillsRel === null || isset($seenSkillDirs[$skillsRel])) {
                    continue;
                }
                $seenSkillDirs[$skillsRel] = true;
                $lotse->skillManager()->syncTo($lotse->basePath($skillsRel), $lang, $recommended);
            }
        }

        $lotse->writeManifest(array_merge($manifest, [
            'version'    => Lotse::VERSION,
            'lang'       => $lang,
            'agents'     => $agents,
            'guidelines' => $enableGuidelines,
            'skills'     => $enableSkills ? $recommended : [],
        ]));

        $this->success('Guidelines et skills Lotse mis à jour (' . count($agents) . ' agent(s), langue : ' . $lang . ').');

        return defined('EXIT_SUCCESS') ? EXIT_SUCCESS : 0;
    }
}
