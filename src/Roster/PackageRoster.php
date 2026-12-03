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
 * Analyseur de stack et d'architecture pour un projet BlitzPHP.
 */
final class PackageRoster
{
    public function __construct(private readonly string $basePath)
    {
    }

    public function detect(): DetectedStack
    {
        $base = rtrim($this->basePath, '\\/');

        $composerJson = $this->readJson($base . DIRECTORY_SEPARATOR . 'composer.json');
        $composerLock = $this->readJson($base . DIRECTORY_SEPARATOR . 'composer.lock');
        $packageJson  = $this->readJson($base . DIRECTORY_SEPARATOR . 'package.json');

        $lockedVersions = $this->extractLockedComposerVersions($composerLock);

        $composerPackages    = $this->resolveComposerMap($composerJson['require'] ?? [], $lockedVersions);
        $composerDevPackages = $this->resolveComposerMap($composerJson['require-dev'] ?? [], $lockedVersions);

        // Si un package est présent dans composer.lock mais absent des require directs (ex: dépendance transitive utile)
        foreach ($lockedVersions as $pkgName => $pkgVersion) {
            if (str_starts_with($pkgName, 'blitz-php/') && ! isset($composerPackages[$pkgName]) && ! isset($composerDevPackages[$pkgName])) {
                $composerPackages[$pkgName] = $pkgVersion;
            }
        }

        $npmPackages = [];

        foreach (['dependencies', 'devDependencies'] as $section) {
            if (is_array($packageJson[$section] ?? null)) {
                foreach ($packageJson[$section] as $name => $version) {
                    if (is_string($name) && is_string($version)) {
                        $npmPackages[$name] = $version;
                    }
                }
            }
        }

        [$architecture, $modules] = $this->detectArchitecture($base);

        $routeFiles     = $this->discoverRouteFiles($base);
        $hasSpecs       = is_dir($base . DIRECTORY_SEPARATOR . 'spec');
        $hasRoutesSplit = is_dir($base . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'Routes');

        $frameworkVersion = $composerPackages['blitz-php/framework']
            ?? $composerDevPackages['blitz-php/framework']
            ?? (defined('BLITZ_CORE_VERSION') ? (string) BLITZ_CORE_VERSION : null);

        return new DetectedStack(
            phpVersion: PHP_VERSION,
            frameworkVersion: $frameworkVersion,
            architecture: $architecture,
            composerPackages: $composerPackages,
            composerDevPackages: $composerDevPackages,
            npmPackages: $npmPackages,
            modules: $modules,
            routeFiles: $routeFiles,
            hasSpecs: $hasSpecs,
            hasRoutesSplit: $hasRoutesSplit,
        );
    }

    /**
     * @return array<string, mixed>
     */
    private function readJson(string $path): array
    {
        if (! is_file($path)) {
            return [];
        }

        $raw = file_get_contents($path);
        if ($raw === false || $raw === '') {
            return [];
        }

        $decoded = json_decode($raw, true);

        return is_array($decoded) ? $decoded : [];
    }

    /**
     * @param array<string, mixed> $composerLock
     *
     * @return array<string, string>
     */
    private function extractLockedComposerVersions(array $composerLock): array
    {
        $versions = [];

        foreach (['packages', 'packages-dev'] as $bucket) {
            if (! is_array($composerLock[$bucket] ?? null)) {
                continue;
            }

            foreach ($composerLock[$bucket] as $pkg) {
                if (is_array($pkg) && isset($pkg['name'], $pkg['version']) && is_string($pkg['name']) && is_string($pkg['version'])) {
                    $versions[$pkg['name']] = $pkg['version'];
                }
            }
        }

        return $versions;
    }

    /**
     * @param array<string, string> $lockedVersions
     *
     * @return array<string, string>
     */
    private function resolveComposerMap(mixed $requireSection, array $lockedVersions): array
    {
        if (! is_array($requireSection)) {
            return [];
        }

        $resolved = [];

        foreach ($requireSection as $name => $constraint) {
            if (! is_string($name) || ! is_string($constraint)) {
                continue;
            }
            if ($name === 'php' || str_starts_with($name, 'ext-') || str_starts_with($name, 'lib-')) {
                continue;
            }
            $resolved[$name] = $lockedVersions[$name] ?? $constraint;
        }

        return $resolved;
    }

    /**
     * @return array{0: string, 1: list<string>}
     */
    private function detectArchitecture(string $base): array
    {
        $domainDirs = $this->listSubdirectories($base . DIRECTORY_SEPARATOR . 'domain');
        if ($domainDirs !== []) {
            return ['ddd', $domainDirs];
        }

        $moduleDirs = $this->listSubdirectories($base . DIRECTORY_SEPARATOR . 'modules');
        if ($moduleDirs !== []) {
            return ['modular', $moduleDirs];
        }

        return ['standard', []];
    }

    /**
     * @return list<string>
     */
    private function listSubdirectories(string $directory): array
    {
        if (! is_dir($directory)) {
            return [];
        }

        $entries = scandir($directory);
        if ($entries === false) {
            return [];
        }

        $dirs = [];

        foreach ($entries as $entry) {
            if ($entry === '.' || $entry === '..' || str_starts_with($entry, '.')) {
                continue;
            }
            if (is_dir($directory . DIRECTORY_SEPARATOR . $entry)) {
                $dirs[] = $entry;
            }
        }

        sort($dirs);

        return $dirs;
    }

    /**
     * @return list<string>
     */
    private function discoverRouteFiles(string $base): array
    {
        $candidates = [
            'app/Config/routes.php',
        ];

        $routesDir = $base . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'Routes';
        if (is_dir($routesDir)) {
            foreach (glob($routesDir . DIRECTORY_SEPARATOR . '*.php') ?: [] as $file) {
                $candidates[] = 'app/Routes/' . basename($file);
            }
        }

        foreach (['modules', 'domain'] as $root) {
            $rootDir = $base . DIRECTORY_SEPARATOR . $root;

            foreach ($this->listSubdirectories($rootDir) as $sub) {
                $routeFile = $rootDir . DIRECTORY_SEPARATOR . $sub . DIRECTORY_SEPARATOR . 'Config' . DIRECTORY_SEPARATOR . 'routes.php';
                if (is_file($routeFile)) {
                    $candidates[] = $root . '/' . $sub . '/Config/routes.php';
                }
            }
        }

        $found = [];

        foreach ($candidates as $rel) {
            $full = $base . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $rel);
            if (is_file($full)) {
                $found[] = $rel;
            }
        }

        return array_values(array_unique($found));
    }
}
