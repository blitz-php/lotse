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

namespace BlitzPHP\Lotse\Roster;

/**
 * Représentation immuable de la pile technique détectée dans le projet BlitzPHP.
 */
final readonly class DetectedStack
{
    /**
     * @param array<string, string> $composerPackages
     * @param array<string, string> $composerDevPackages
     * @param array<string, string> $npmPackages
     * @param list<string>          $modules
     * @param list<string>          $routeFiles
     */
    public function __construct(
        public string $phpVersion,
        public ?string $frameworkVersion,
        public string $architecture,
        public array $composerPackages = [],
        public array $composerDevPackages = [],
        public array $npmPackages = [],
        public array $modules = [],
        public array $routeFiles = [],
        public bool $hasSpecs = false,
        public bool $hasRoutesSplit = false,
    ) {
    }

    public function hasComposerPackage(string $name): bool
    {
        return isset($this->composerPackages[$name]) || isset($this->composerDevPackages[$name]);
    }

    public function composerVersion(string $name): ?string
    {
        return $this->composerPackages[$name] ?? $this->composerDevPackages[$name] ?? null;
    }

    public function hasNpmPackage(string $name): bool
    {
        return isset($this->npmPackages[$name]);
    }

    /**
     * @param list<string> $names
     */
    public function hasAnyPackage(array $names): bool
    {
        foreach ($names as $name) {
            if ($this->hasComposerPackage($name) || $this->hasNpmPackage($name)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Retourne les packages de l'écosystème BlitzPHP détectés avec leurs versions.
     *
     * @return array<string, string>
     */
    public function ecosystemPackages(): array
    {
        $all       = array_merge($this->composerPackages, $this->composerDevPackages);
        $ecosystem = [];

        foreach ($all as $name => $version) {
            if (
                str_starts_with($name, 'blitz-php/')
                || str_starts_with($name, 'dimtrovich/blitzphp-')
                || $name === 'dimtrovich/zygot'
                || $name === 'kahlan/kahlan'
                || $name === 'phpstan/phpstan'
            ) {
                $ecosystem[$name] = $version;
            }
        }

        ksort($ecosystem);

        return $ecosystem;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'php_version'        => $this->phpVersion,
            'framework_version'  => $this->frameworkVersion,
            'architecture'       => $this->architecture,
            'ecosystem_packages' => $this->ecosystemPackages(),
            'composer_packages'  => $this->composerPackages,
            'composer_dev'       => $this->composerDevPackages,
            'npm_packages'       => $this->npmPackages,
            'modules'            => $this->modules,
            'route_files'        => $this->routeFiles,
            'has_specs'          => $this->hasSpecs,
            'has_routes_split'   => $this->hasRoutesSplit,
        ];
    }
}
