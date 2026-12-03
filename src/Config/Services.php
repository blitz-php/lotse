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

use BlitzPHP\Container\Services as BaseServices;
use BlitzPHP\Lotse\Lotse;

class Services extends BaseServices
{
    /**
     * Service principal BlitzPHP Lotse.
     */
    public static function lotse(bool $shared = true): Lotse
    {
        if ($shared) {
            return static::sharedInstance('lotse');
        }

        return new Lotse();
    }
}
