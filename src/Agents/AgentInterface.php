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

namespace BlitzPHP\Lotse\Agents;

use BlitzPHP\Lotse\Guidelines\MarkerInjector;

interface AgentInterface
{
    public function id(): string;

    public function name(): string;

    /**
     * Chemin relatif (depuis la racine projet) du fichier de guidelines.
     */
    public function guidelinesPath(): string;

    /**
     * Chemin relatif du fichier de configuration MCP, ou null si non applicable.
     */
    public function mcpConfigPath(): ?string;

    /**
     * Chemin relatif du dossier des Agent Skills, ou null si non supporté.
     */
    public function skillsPath(): ?string;

    /**
     * Détecte si cet agent est déjà configuré ou utilisé dans le projet.
     */
    public function detect(string $basePath): bool;

    /**
     * Écrit ou met à jour le fichier de guidelines de manière idempotente.
     *
     * @return string Chemin relatif du fichier écrit
     */
    public function writeGuidelines(string $basePath, string $guidelinesContent, MarkerInjector $injector, string $markerTag): string;

    /**
     * Fusionne la configuration du serveur MCP dans le fichier de l'agent.
     *
     * @param array{serverName: string, command: string, args: list<string>, env?: array<string, string>} $mcpServerSpec
     *
     * @return string|null Chemin relatif du fichier mis à jour, ou null si l'agent ne gère pas de config MCP fichier
     */
    public function writeMcpConfig(string $basePath, array $mcpServerSpec): ?string;
}
