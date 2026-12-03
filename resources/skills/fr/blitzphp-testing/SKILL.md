---
name: blitzphp-testing
description: Tests et qualité statique dans BlitzPHP — specs BDD Kahlan (spec/*.spec.php), amorçage kahlan-config.php via Boot::console/Boot::test, closures non statiques obligatoires, PHPStan niveau 4+ et blitz-php/coding-standard (php-cs-fixer). S'active sur "Kahlan", "spec/", "kahlan-config.php", "composer test", "phpstan" ou "coding-standard".
version: 2.0.0
---

# Tests & Assurance Qualité BlitzPHP — Référence

Les applications et packages BlitzPHP utilisent **Kahlan** (`kahlan/kahlan`) pour les tests BDD (et non PHPUnit/Pest par défaut), accompagnés de **PHPStan** et **`blitz-php/coding-standard`** (`php-cs-fixer`).

> **Skills associés** : `blitzphp-core` pour les conventions de code, `blitzphp-vollmacht` pour `Vollmacht::actingAs()` en test OAuth2.

## Documents de référence

| Référence | Quand la lire |
|---|---|
| `references/kahlan-and-quality.md` | `kahlan-config.php`, `Boot::console/test`, matchers/doubles Kahlan, `.php-cs-fixer.dist.php`, `phpstan.neon.dist` |

---

## Règles essentielles (avec justification)

1. **Ne mettez JAMAIS `static function` sur les closures Kahlan `describe()`, `beforeEach()`, `afterEach()` ou `it()`** — Kahlan lie `$this` à chaque bloc via `Closure::bind()` ; une closure `static` échoue silencieusement ou lève une `TypeError` !
2. **Excluez `spec/` de la règle `static_lambda` de `php-cs-fixer`** (comme `blitz-php/framework` qui ne scanne que `src/` dans `.php-cs-fixer.dist.php`) — évite que `composer cs:fix` casse vos tests Kahlan.
3. **Gardez les helpers de test locaux à chaque fichier `.spec.php`** sauf bootstrap dédié dans `tests/_support` / `spec/support`.
4. **Nettoyez systématiquement les fichiers/dossiers temporaires dans `afterEach()`** et isolez les tests de BDD sur un groupe `testing`.
5. **Exécutez le pipeline complet (`composer ci`) après vos modifications finales** : `@cs` (`php-cs-fixer --dry-run`), `@analyze` (`phpstan`) et `@test` (`kahlan`).

---

## Anatomie d'une spec Kahlan (`spec/Services/FeeService.spec.php`)

```php
<?php

declare(strict_types=1);

use App\Services\FeeService;

use function Kahlan\beforeEach;
use function Kahlan\describe;
use function Kahlan\expect;
use function Kahlan\it;

describe('FeeService', function (): void {
    $service = null;

    beforeEach(function () use (&$service): void {
        $service = new FeeService();
    });

    it('calcule correctement la commission en pourcentage', function () use (&$service): void {
        expect($service->calculate(10_000, 0.025))->toBe(250);
    });

    it('lève une exception sur un montant négatif', function () use (&$service): void {
        expect(static fn () => $service->calculate(-100, 0.02))->toThrow(new InvalidArgumentException());
    });
});
```

---

## ❌ Anti-patterns

- ❌ Écrire `describe('Suite', static function (): void { ... })` ou `it('...', static function ...)` dans les specs Kahlan.
- ❌ Écrire des tests PHPUnit `class FooTest extends TestCase` ou Pest `test(...)` alors que le projet utilise Kahlan `spec/*.spec.php`.
- ❌ Oublier `composer analyze` ou `composer cs` avant de terminer une fonctionnalité.
- ❌ Laisser des scripts temporaires `test.php` à la racine au lieu d'écrire des specs pérennes sous `spec/`.
