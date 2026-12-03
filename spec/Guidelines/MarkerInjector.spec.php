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

use BlitzPHP\Lotse\Guidelines\MarkerInjector;

use function Kahlan\describe;
use function Kahlan\expect;
use function Kahlan\it;

describe('MarkerInjector', function (): void {
    it('injecte les marqueurs dans un fichier vide', function (): void {
        $injector = new MarkerInjector();
        $result   = $injector->inject('', '# BlitzPHP Rules');

        expect($result)->toBe("<blitz-lotse-guidelines>\n# BlitzPHP Rules\n</blitz-lotse-guidelines>\n");
    });

    it('préserve le contenu utilisateur avant et après lors d\'une mise à jour', function (): void {
        $injector = new MarkerInjector();
        $existing = "# Custom Top\n\n<blitz-lotse-guidelines>\nOld rules\n</blitz-lotse-guidelines>\n\n# Custom Bottom\n";

        $updated = $injector->inject($existing, 'New rules');

        expect($updated)->toContain('# Custom Top');
        expect($updated)->toContain('# Custom Bottom');
        expect($updated)->toContain("<blitz-lotse-guidelines>\nNew rules\n</blitz-lotse-guidelines>");
        expect($updated)->not->toContain('Old rules');
    });

    it('ajoute les marqueurs en fin de fichier existant sans marqueurs', function (): void {
        $injector = new MarkerInjector();
        $updated  = $injector->inject("# Team Notes\nKeep controllers thin.", 'Generated block');

        expect($updated)->toBe("# Team Notes\nKeep controllers thin.\n\n<blitz-lotse-guidelines>\nGenerated block\n</blitz-lotse-guidelines>\n");
    });

    it('retire proprement le bloc généré avec strip()', function (): void {
        $injector = new MarkerInjector();
        $content  = "# Custom\n\n<blitz-lotse-guidelines>\nGenerated\n</blitz-lotse-guidelines>\n";

        expect($injector->strip($content))->toBe("# Custom\n");
    });
});
