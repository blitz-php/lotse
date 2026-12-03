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

namespace BlitzPHP\Lotse\Config;

class Registrar
{
    /**
     * Enregistre les fichiers de configuration publiables de Lotse.
     *
     * @return list<string>
     */
    public static function config(): array
    {
        return ['lotse'];
    }
}
