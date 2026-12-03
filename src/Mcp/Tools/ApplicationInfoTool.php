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

namespace BlitzPHP\Lotse\Mcp\Tools;

use BlitzPHP\Lotse\Lotse;
use BlitzPHP\Lotse\Mcp\ToolInterface;
use BlitzPHP\Lotse\Mcp\ToolResult;
use stdClass;

/**
 * Retourne les informations sur l'application BlitzPHP, la stack détectée et les entités/modèles.
 */
final class ApplicationInfoTool implements ToolInterface
{
    public function __construct(private readonly Lotse $lotse)
    {
    }

    public function name(): string
    {
        return 'application-info';
    }

    public function description(): string
    {
        return 'Inspect BlitzPHP version, PHP version, environment, project architecture (standard/modular/ddd), installed ecosystem packages, and discovered models/entities.';
    }

    public function inputSchema(): array
    {
        return [
            'type'       => 'object',
            'properties' => new stdClass(),
        ];
    }

    public function execute(array $arguments): ToolResult
    {
        $stack    = $this->lotse->roster()->detect();
        $basePath = $this->lotse->basePath();

        $appName = function_exists('config') ? config('app.name', null) : null;
        $env     = defined('ENVIRONMENT') ? (string) ENVIRONMENT : (getenv('ENVIRONMENT') ?: 'unknown');

        return ToolResult::json([
            'app_name'           => $appName,
            'environment'        => $env,
            'php_version'        => $stack->phpVersion,
            'framework_version'  => $stack->frameworkVersion,
            'architecture'       => $stack->architecture,
            'modules'            => $stack->modules,
            'has_routes_split'   => $stack->hasRoutesSplit,
            'has_specs'          => $stack->hasSpecs,
            'route_files'        => $stack->routeFiles,
            'ecosystem_packages' => $stack->ecosystemPackages(),
            'npm_packages'       => $stack->npmPackages,
            'models'             => $this->discoverPhpClasses($basePath, 'Models'),
            'entities'           => $this->discoverPhpClasses($basePath, 'Entities'),
        ]);
    }

    /**
     * @return list<string>
     */
    private function discoverPhpClasses(string $basePath, string $folder): array
    {
        $roots = [
            $basePath . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . $folder,
        ];

        foreach (['modules', 'domain'] as $parent) {
            $parentDir = $basePath . DIRECTORY_SEPARATOR . $parent;
            if (! is_dir($parentDir)) {
                continue;
            }

            foreach (scandir($parentDir) ?: [] as $sub) {
                if ($sub === '.' || $sub === '..') {
                    continue;
                }
                $candidate = $parentDir . DIRECTORY_SEPARATOR . $sub . DIRECTORY_SEPARATOR . $folder;
                if (is_dir($candidate)) {
                    $roots[] = $candidate;
                }
            }
        }

        $files = [];

        foreach ($roots as $dir) {
            if (! is_dir($dir)) {
                continue;
            }

            foreach (glob($dir . DIRECTORY_SEPARATOR . '*.php') ?: [] as $file) {
                $rel     = str_replace($basePath . DIRECTORY_SEPARATOR, '', $file);
                $files[] = str_replace('\\', '/', $rel);
            }
        }

        sort($files);

        return $files;
    }
}
