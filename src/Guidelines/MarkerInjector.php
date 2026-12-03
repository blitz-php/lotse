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

namespace BlitzPHP\Lotse\Guidelines;

use BlitzPHP\Lotse\Lotse;

/**
 * Injecte et met à jour les guidelines générées entre balises dédiées,
 * tout en préservant intégralement le contenu utilisateur hors balises.
 */
final class MarkerInjector
{
    public function inject(string $existingContent, string $generatedBlock, string $tag = Lotse::MARKER_TAG): string
    {
        $openTag  = "<{$tag}>";
        $closeTag = "</{$tag}>";
        $wrapped  = $openTag . "\n" . trim($generatedBlock) . "\n" . $closeTag;

        $pattern = '/<' . preg_quote($tag, '/') . '>.*?<\/' . preg_quote($tag, '/') . '>/s';

        if (preg_match($pattern, $existingContent) === 1) {
            $updated = (string) preg_replace_callback(
                $pattern,
                static fn (): string => $wrapped,
                $existingContent,
                1,
            );

            return rtrim($updated) . "\n";
        }

        $trimmed = rtrim($existingContent);
        if ($trimmed === '') {
            return $wrapped . "\n";
        }

        return $trimmed . "\n\n" . $wrapped . "\n";
    }

    public function strip(string $existingContent, string $tag = Lotse::MARKER_TAG): string
    {
        $pattern = '/\s*<' . preg_quote($tag, '/') . '>.*?<\/' . preg_quote($tag, '/') . '>\s*/s';
        $cleaned = (string) preg_replace($pattern, "\n\n", $existingContent);

        return trim($cleaned) === '' ? '' : trim($cleaned) . "\n";
    }
}
