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
use Throwable;

/**
 * Installe et configure BlitzPHP Lotse (guidelines, skills et serveur MCP) pour les agents IA.
 */
class InstallCommand extends Command
{
    protected string $group       = 'Lotse';
    protected string $service     = 'Service Lotse';
    protected string $name        = 'lotse:install';
    protected string $description = 'Configure BlitzPHP Lotse (guidelines, Agent Skills et serveur MCP) pour vos assistants IA.';

    /**
     * {@inheritDoc}
     */
    protected array $options = [
        '--lang'           => ['Langue des guidelines et skills (en ou fr).'],
        '--agents'         => ['Agents IA cibles séparés par des virgules (antigravity,copilot,claude,cursor,codex,windsurf,junie ou all).'],
        '--no-mcp'         => ['Ne pas générer la configuration du serveur MCP.'],
        '--no-guidelines'  => ['Ne pas générer les fichiers de guidelines.'],
        '--no-skills'      => ['Ne pas synchroniser les Agent Skills.'],
        '--no-interaction' => ['Exécution non interactive avec les valeurs par défaut.'],
        '--publish-config' => ['Publier app/Config/lotse.php dans l\'application.'],
    ];

    public function handle(): int
    {
        $lotse    = new Lotse();
        $stack    = $lotse->roster()->detect();
        $registry = $lotse->agentRegistry();
        $nonInt   = (bool) $this->option('no-interaction', false);

        $packages = $stack->ecosystemPackages();

        $this->alert()->info('BlitzPHP Lotse — Installation & Configuration');
        $this->eol();
        $this->info('Stack détectée :');
        $this->line('  • PHP          : ' . $stack->phpVersion);
        $this->line('  • BlitzPHP     : ' . ($stack->frameworkVersion ?? 'inconnu'));
        $this->line('  • Architecture : ' . $stack->architecture . ($stack->modules !== [] ? ' (' . implode(', ', $stack->modules) . ')' : ''));
        $this->line('  • Packages     : ' . ($packages === [] ? 'aucun package additionnel' : implode(', ', array_keys($packages))));
        $this->eol();

        // 1. Langue
        $langOpt = $this->option('lang');
        if (is_string($langOpt) && in_array($langOpt, ['en', 'fr'], true)) {
            $lang = $langOpt;
        } elseif ($nonInt) {
            $lang = $lotse->lang();
        } else {
            $lang = (string) $this->choice(
                'Dans quelle langue souhaitez-vous générer les guidelines et skills ?',
                [
                    'en' => 'English (Recommandé pour la précision des LLM)',
                    'fr' => 'Français (Cohérent avec la documentation FR BlitzPHP)',
                ],
                $lotse->lang(),
            );
        }

        // 2. Agents cibles
        $agentsOpt      = $this->option('agents');
        $selectedAgents = $this->resolveSelectedAgents($agentsOpt, $registry->ids(), $registry->detectInstalled($lotse->basePath()), $nonInt);

        if ($selectedAgents === []) {
            $this->warn('Aucun agent sélectionné. Opération annulée.');

            return defined('EXIT_SUCCESS') ? EXIT_SUCCESS : 0;
        }

        // 3. Options de génération
        $enableGuidelines = ! (bool) $this->option('no-guidelines', false);
        $enableMcp        = ! (bool) $this->option('no-mcp', false);
        $enableSkills     = ! (bool) $this->option('no-skills', false);

        if (! $nonInt && $agentsOpt === null) {
            if ($enableGuidelines) {
                $enableGuidelines = $this->confirm('Générer/mettre à jour les guidelines BlitzPHP ?', 'y');
            }
            if ($enableMcp) {
                $enableMcp = $this->confirm('Configurer le serveur MCP local (php klinge lotse:mcp) ?', 'y');
            }
            if ($enableSkills) {
                $enableSkills = $this->confirm('Synchroniser les Agent Skills adaptés à votre stack ?', 'y');
            }
        }

        $writtenGuidelines = [];
        $writtenMcp        = [];
        $syncedSkillsDirs  = [];

        // 4. Guidelines
        if ($enableGuidelines) {
            $this->task('Génération des guidelines BlitzPHP (' . strtoupper($lang) . ')...');
            $guidelines = $lotse->guidelineComposer()->compose($stack, $lang);
            $injector   = $lotse->markerInjector();
            $markerTag  = (string) $lotse->config('guidelines.marker', Lotse::MARKER_TAG);

            $seenGuidelinePaths = [];

            foreach ($selectedAgents as $agentId) {
                $agent = $registry->get($agentId);
                $rel   = $agent->guidelinesPath();
                if (isset($seenGuidelinePaths[$rel])) {
                    continue;
                }
                $seenGuidelinePaths[$rel] = true;
                $writtenGuidelines[]      = $agent->writeGuidelines($lotse->basePath(), $guidelines, $injector, $markerTag);
            }
        }

        // 5. MCP
        if ($enableMcp) {
            $this->task('Configuration du serveur MCP local...');
            $mcpSpec = [
                'serverName' => (string) $lotse->config('mcp.server_name', 'blitzphp-lotse'),
                'command'    => 'php',
                'args'       => ['klinge', 'lotse:mcp', '--no-header'],
            ];

            $seenMcpPaths = [];

            foreach ($selectedAgents as $agentId) {
                $agent = $registry->get($agentId);
                $rel   = $agent->mcpConfigPath();
                if ($rel === null || isset($seenMcpPaths[$rel])) {
                    continue;
                }
                $seenMcpPaths[$rel] = true;
                $written            = $agent->writeMcpConfig($lotse->basePath(), $mcpSpec);
                if ($written !== null) {
                    $writtenMcp[] = $written;
                }
            }
        }

        // 6. Skills
        $recommendedSkills = $lotse->skillManager()->recommendForStack($stack);
        if ($enableSkills) {
            $this->task('Synchronisation des Agent Skills...');
            $seenSkillDirs = [];

            foreach ($selectedAgents as $agentId) {
                $agent     = $registry->get($agentId);
                $skillsRel = $agent->skillsPath();
                if ($skillsRel === null || isset($seenSkillDirs[$skillsRel])) {
                    continue;
                }
                $seenSkillDirs[$skillsRel] = true;
                $lotse->skillManager()->syncTo($lotse->basePath($skillsRel), $lang, $recommendedSkills);
                $syncedSkillsDirs[] = $skillsRel;
            }
        }

        // 7. Publication optionnelle de config/lotse.php
        if ((bool) $this->option('publish-config', false)) {
            $this->publishConfigFile($lotse);
        }

        // 8. Sauvegarde du manifeste lotse.json
        $lotse->writeManifest([
            'version'    => Lotse::VERSION,
            'lang'       => $lang,
            'agents'     => $selectedAgents,
            'guidelines' => $enableGuidelines,
            'mcp'        => $enableMcp,
            'skills'     => $enableSkills ? $recommendedSkills : [],
        ]);

        $this->eol();
        $this->success('BlitzPHP Lotse a été installé avec succès !');
        $this->line('  • Manifeste       : ' . Lotse::MANIFEST_FILE);
        if ($writtenGuidelines !== []) {
            $this->line('  • Guidelines      : ' . implode(', ', $writtenGuidelines));
        }
        if ($writtenMcp !== []) {
            $this->line('  • Serveur MCP     : ' . implode(', ', $writtenMcp));
        }
        if ($syncedSkillsDirs !== []) {
            $this->line('  • Skills (' . count($recommendedSkills) . ')     : ' . implode(', ', $syncedSkillsDirs));
        }
        $this->eol();
        $this->comment('Astuce : ajoutez "@php klinge lotse:update --no-header" à "post-update-cmd" dans composer.json pour maintenir vos règles à jour.');

        return defined('EXIT_SUCCESS') ? EXIT_SUCCESS : 0;
    }

    /**
     * @param list<string> $availableIds
     * @param list<string> $detectedIds
     *
     * @return list<string>
     */
    private function resolveSelectedAgents(mixed $agentsOpt, array $availableIds, array $detectedIds, bool $nonInt): array
    {
        if (is_string($agentsOpt) && trim($agentsOpt) !== '') {
            if (strtolower(trim($agentsOpt)) === 'all') {
                return $availableIds;
            }

            $parts = array_filter(array_map(static fn (string $v): string => strtolower(trim($v)), explode(',', $agentsOpt)));

            return array_values(array_intersect($parts, $availableIds));
        }

        $defaultAgents = $detectedIds !== [] ? $detectedIds : ['antigravity', 'copilot'];

        if ($nonInt) {
            return $defaultAgents;
        }

        $labels = [
            'antigravity' => 'Antigravity (AGENTS.md + .agents/skills + .mcp.json)',
            'copilot'     => 'GitHub Copilot / VS Code (.github/copilot-instructions.md + .vscode/mcp.json)',
            'claude'      => 'Claude Code (CLAUDE.md + .claude/skills + .mcp.json)',
            'cursor'      => 'Cursor (.cursor/rules/blitzphp-lotse.mdc + .cursor/mcp.json)',
            'codex'       => 'OpenAI Codex (AGENTS.md + .codex/config.toml)',
            'windsurf'    => 'Windsurf (.windsurf/rules/blitzphp-lotse.md)',
            'junie'       => 'JetBrains Junie (.junie/guidelines.md)',
        ];

        try {
            $chosen = $this->choices(
                'Quels agents / IDE souhaitez-vous configurer ? (ex: antigravity,copilot)',
                $labels,
                $defaultAgents,
            );

            $valid = array_values(array_intersect(array_map('strval', $chosen), $availableIds));

            return $valid !== [] ? $valid : $defaultAgents;
        } catch (Throwable) {
            return $defaultAgents;
        }
    }

    private function publishConfigFile(Lotse $lotse): void
    {
        $source = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'Config' . DIRECTORY_SEPARATOR . 'lotse.php';
        $dest   = $lotse->basePath('app/Config/lotse.php');

        if (! is_file($source) || is_file($dest)) {
            return;
        }

        $dir = dirname($dest);
        if (! is_dir($dir)) {
            mkdir($dir, 0777, true);
        }

        copy($source, $dest);
        $this->line('  • Config publiée  : app/Config/lotse.php');
    }
}
