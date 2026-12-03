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

$env = static fn (string $key, mixed $default = null): mixed => function_exists('env') ? env($key, $default) : $default;

return [
    /*
    |--------------------------------------------------------------------------
    | Activation de Lotse
    |--------------------------------------------------------------------------
    */
    'enabled' => (bool) $env('LOTSE_ENABLED', true),

    /*
    |--------------------------------------------------------------------------
    | Langue par défaut des guidelines et skills générés ('en' ou 'fr')
    |--------------------------------------------------------------------------
    */
    'lang' => $env('LOTSE_LANG', 'en'),

    /*
    |--------------------------------------------------------------------------
    | Agents IA ciblés (surchargé par lotse.json lorsqu'il existe)
    |--------------------------------------------------------------------------
    */
    'agents' => [],

    /*
    |--------------------------------------------------------------------------
    | Configuration des guidelines
    |--------------------------------------------------------------------------
    */
    'guidelines' => [
        'enabled'     => true,
        'custom_path' => '.ai/guidelines',
        'marker'      => 'blitz-lotse-guidelines',
    ],

    /*
    |--------------------------------------------------------------------------
    | Configuration des Agent Skills
    |--------------------------------------------------------------------------
    */
    'skills' => [
        'enabled'     => true,
        'custom_path' => '.ai/skills',
    ],

    /*
    |--------------------------------------------------------------------------
    | Serveur MCP local
    |--------------------------------------------------------------------------
    */
    'mcp' => [
        'enabled'         => true,
        'server_name'     => 'blitzphp-lotse',
        'allow_tinker'    => (bool) $env('LOTSE_ALLOW_TINKER', false),
        'query_max_rows'  => 100,
        'log_max_entries' => 50,
        'tools'           => [
            'include' => [],
            'exclude' => [],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Documentation & Recherche (Markdown embarqué + API distante optionnelle)
    |--------------------------------------------------------------------------
    */
    'docs' => [
        'remote_url'     => $env('LOTSE_DOCS_API_URL', null),
        'remote_timeout' => 5,
        'extra_paths'    => [],
    ],

    /*
    |--------------------------------------------------------------------------
    | Clés sensibles masquées automatiquement par get-config
    |--------------------------------------------------------------------------
    */
    'sensitive_keys' => [
        'password',
        'passwd',
        'pwd',
        'secret',
        'key',
        'token',
        'dsn',
        'private',
        'salt',
        'credential',
        'auth',
        'bearer',
        'api_key',
        'apikey',
    ],
];
