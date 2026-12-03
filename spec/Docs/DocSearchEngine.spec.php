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

use BlitzPHP\Lotse\Lotse;

use function Kahlan\describe;
use function Kahlan\expect;
use function Kahlan\it;

describe('DocSearchEngine', function (): void {
    it('trouve les documentations pertinentes en anglais et en français', function (): void {
        $lotse  = new Lotse(dirname(__DIR__, 2));
        $engine = $lotse->docSearchEngine();

        $localeResults = $engine->search('setLocale translator', 'en', null, 3);
        expect($localeResults)->not->toBeEmpty();
        expect($localeResults[0]['snippet'])->toContain('translator');

        $vollmachtResults = $engine->search('auth:vollmacht HasApiTokens', 'fr', null, 3);
        expect($vollmachtResults)->not->toBeEmpty();
        expect($vollmachtResults[0]['snippet'])->toContain('HasApiTokens');

        $htmxResults = $engine->search('hxFlash hxLocation', 'en', 'frontend', 3);
        expect($htmxResults)->not->toBeEmpty();
        expect($htmxResults[0]['topic'])->toContain('frontend');

        $eventsResults = $engine->search('EventListenerInterface stopPropagation', 'fr', null, 3);
        expect($eventsResults)->not->toBeEmpty();
        expect($eventsResults[0]['snippet'])->toContain('EventListenerInterface');

        $mailResults = $engine->search('envoi Mailable make:mail', 'en', null, 3);
        expect($mailResults)->not->toBeEmpty();
        expect($mailResults[0]['snippet'])->toContain('envoi');

        $cspResults = $engine->search('cspScriptNonce EncryptCookies', 'fr', null, 3);
        expect($cspResults)->not->toBeEmpty();
        expect($cspResults[0]['snippet'])->toContain('EncryptCookies');

        $utilResults = $engine->search('Inflector Formatter', 'en', null, 3);
        expect($utilResults)->not->toBeEmpty();
        expect($utilResults[0]['snippet'])->toContain('Inflector');
    });

    it('respecte la limite demandée et gère les requêtes vides', function (): void {
        $lotse  = new Lotse(dirname(__DIR__, 2));
        $engine = $lotse->docSearchEngine();

        expect($engine->search('   '))->toBe([]);
        expect(count($engine->search('BlitzPHP', 'all', null, 2)))->toBe(2);
    });
});
