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

namespace BlitzPHP\Lotse;

use BlitzPHP\Lotse\Agents\AgentRegistry;
use BlitzPHP\Lotse\Docs\DocSearchEngine;
use BlitzPHP\Lotse\Docs\RemoteDocsClient;
use BlitzPHP\Lotse\Guidelines\GuidelineComposer;
use BlitzPHP\Lotse\Guidelines\MarkerInjector;
use BlitzPHP\Lotse\Guidelines\SkillManager;
use BlitzPHP\Lotse\Mcp\ToolRegistry;
use BlitzPHP\Lotse\Mcp\Tools\ApplicationInfoTool;
use BlitzPHP\Lotse\Mcp\Tools\DatabaseConnectionsTool;
use BlitzPHP\Lotse\Mcp\Tools\DatabaseQueryTool;
use BlitzPHP\Lotse\Mcp\Tools\DatabaseSchemaTool;
use BlitzPHP\Lotse\Mcp\Tools\GetAbsoluteUrlTool;
use BlitzPHP\Lotse\Mcp\Tools\GetConfigTool;
use BlitzPHP\Lotse\Mcp\Tools\ListEnvVarsTool;
use BlitzPHP\Lotse\Mcp\Tools\ListKlingeCommandsTool;
use BlitzPHP\Lotse\Mcp\Tools\ListMigrationsTool;
use BlitzPHP\Lotse\Mcp\Tools\ListRoutesTool;
use BlitzPHP\Lotse\Mcp\Tools\ListSkillsTool;
use BlitzPHP\Lotse\Mcp\Tools\ReadLogsTool;
use BlitzPHP\Lotse\Mcp\Tools\SearchDocsTool;
use BlitzPHP\Lotse\Mcp\Tools\TinkerTool;
use BlitzPHP\Lotse\Roster\PackageRoster;
use stdClass;
use Throwable;

/**
 * Point d'entrée principal de BlitzPHP Lotse (pilote de développement agentique).
 */
final class Lotse
{
    public const VERSION       = '1.0.0';
    public const MARKER_TAG    = 'blitz-lotse-guidelines';
    public const MANIFEST_FILE = 'lotse.json';

    private readonly string $basePath;

    /**
     * @var array<string, mixed>
     */
    private array $config;

    /**
     * @param array<string, mixed> $config
     */
    public function __construct(?string $basePath = null, array $config = [])
    {
        $resolvedBase   = $basePath ?? (defined('ROOTPATH') ? (string) ROOTPATH : (string) getcwd());
        $this->basePath = rtrim($resolvedBase, '\\/');

        $defaults = $this->loadDefaultConfig();
        $runtime  = $this->loadRuntimeConfig();

        $this->config = array_replace_recursive($defaults, $runtime, $config);
    }

    public function basePath(string $subpath = ''): string
    {
        if ($subpath === '') {
            return $this->basePath;
        }

        return $this->basePath . DIRECTORY_SEPARATOR . ltrim(str_replace('/', DIRECTORY_SEPARATOR, $subpath), DIRECTORY_SEPARATOR);
    }

    public function resourcesPath(string $subpath = ''): string
    {
        $root = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'resources';
        if ($subpath === '') {
            return $root;
        }

        return $root . DIRECTORY_SEPARATOR . ltrim(str_replace('/', DIRECTORY_SEPARATOR, $subpath), DIRECTORY_SEPARATOR);
    }

    public function config(string $key, mixed $default = null): mixed
    {
        $segments = explode('.', $key);
        $cursor   = $this->config;

        foreach ($segments as $segment) {
            if (! is_array($cursor) || ! array_key_exists($segment, $cursor)) {
                return $default;
            }
            $cursor = $cursor[$segment];
        }

        return $cursor;
    }

    public function lang(): string
    {
        $manifest = $this->readManifest();
        $lang     = $manifest['lang'] ?? $this->config('lang', 'en');

        return is_string($lang) && in_array($lang, ['en', 'fr'], true) ? $lang : 'en';
    }

    public function roster(): PackageRoster
    {
        return new PackageRoster($this->basePath);
    }

    public function markerInjector(): MarkerInjector
    {
        return new MarkerInjector();
    }

    public function guidelineComposer(): GuidelineComposer
    {
        return new GuidelineComposer($this);
    }

    public function skillManager(): SkillManager
    {
        return new SkillManager($this);
    }

    public function agentRegistry(): AgentRegistry
    {
        return new AgentRegistry();
    }

    public function docSearchEngine(): DocSearchEngine
    {
        $remoteUrl = $this->config('docs.remote_url', null);
        $timeout   = (int) $this->config('docs.remote_timeout', 5);
        $extra     = $this->config('docs.extra_paths', []);

        $remote = new RemoteDocsClient(
            is_string($remoteUrl) ? $remoteUrl : null,
            $timeout,
        );

        return new DocSearchEngine(
            $this->resourcesPath('docs'),
            is_array($extra) ? array_values(array_filter($extra, 'is_string')) : [],
            $remote,
        );
    }

    public function toolRegistry(): ToolRegistry
    {
        $exclude = $this->config('mcp.tools.exclude', []);
        $include = $this->config('mcp.tools.include', []);

        $registry = new ToolRegistry(
            tools: [
                new ApplicationInfoTool($this),
                new ListRoutesTool(),
                new DatabaseConnectionsTool(),
                new DatabaseSchemaTool(),
                new DatabaseQueryTool($this),
                new ListMigrationsTool($this),
                new ListKlingeCommandsTool(),
                new GetConfigTool($this),
                new ListEnvVarsTool($this),
                new ReadLogsTool($this),
                new GetAbsoluteUrlTool(),
                new SearchDocsTool($this),
                new ListSkillsTool($this),
                new TinkerTool($this),
            ],
            exclude: is_array($exclude) ? array_values(array_filter($exclude, 'is_string')) : [],
        );

        if (is_array($include)) {
            foreach ($include as $extraTool) {
                $registry->registerClassOrInstance($extraTool);
            }
        }

        return $registry;
    }

    /**
     * @return array<string, mixed>
     */
    public function readManifest(): array
    {
        $path = $this->basePath(self::MANIFEST_FILE);
        if (! is_file($path)) {
            return [];
        }

        $raw = file_get_contents($path);
        if ($raw === false || trim($raw) === '') {
            return [];
        }

        $decoded = json_decode($raw, true);

        return is_array($decoded) ? $decoded : [];
    }

    /**
     * @param array<string, mixed> $data
     */
    public function writeManifest(array $data): void
    {
        $encoded = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        file_put_contents($this->basePath(self::MANIFEST_FILE), ($encoded === false ? '{}' : $encoded) . "\n");
    }

    /**
     * @return array<string, mixed>
     */
    private function loadDefaultConfig(): array
    {
        // En dehors d'un boot complet BlitzPHP (ex: tests unitaires), env() peut ne pas exister
        if (! function_exists('env')) {
            return [
                'enabled'    => true,
                'lang'       => 'en',
                'agents'     => [],
                'guidelines' => [
                    'enabled'     => true,
                    'custom_path' => '.ai/guidelines',
                    'marker'      => self::MARKER_TAG,
                ],
                'skills' => [
                    'enabled'     => true,
                    'custom_path' => '.ai/skills',
                ],
                'mcp' => [
                    'enabled'         => true,
                    'server_name'     => 'blitzphp-lotse',
                    'allow_tinker'    => false,
                    'query_max_rows'  => 100,
                    'log_max_entries' => 50,
                    'tools'           => [
                        'include' => [],
                        'exclude' => [],
                    ],
                ],
                'docs' => [
                    'remote_url'     => null,
                    'remote_timeout' => 5,
                    'extra_paths'    => [],
                ],
                'sensitive_keys' => [
                    'password', 'passwd', 'pwd', 'secret', 'key', 'token',
                    'dsn', 'private', 'salt', 'credential', 'auth', 'bearer', 'api_key', 'apikey',
                ],
            ];
        }

        $configFile = __DIR__ . DIRECTORY_SEPARATOR . 'Config' . DIRECTORY_SEPARATOR . 'lotse.php';
        $loaded     = is_file($configFile) ? require $configFile : [];

        return is_array($loaded) ? $loaded : [];
    }

    /**
     * @return array<string, mixed>
     */
    private function loadRuntimeConfig(): array
    {
        if (! function_exists('config')) {
            return [];
        }

        try {
            $sentinel = new stdClass();
            $runtime  = config('lotse', $sentinel);

            return is_array($runtime) ? $runtime : [];
        } catch (Throwable) {
            return [];
        }
    }
}
