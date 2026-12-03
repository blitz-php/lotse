---
name: blitzphp-testing
description: Testing and static quality checks in BlitzPHP — Kahlan BDD specs (spec/*.spec.php), kahlan-config.php bootstrapping with Boot::console/Boot::test, non-static closures requirement, PHPStan level 4+, and blitz-php/coding-standard (php-cs-fixer). Activates on mentions of "Kahlan", "spec/", "kahlan-config.php", "composer test", "phpstan", or "coding-standard".
version: 2.0.0
---

# BlitzPHP Testing & Quality Assurance — Reference

BlitzPHP applications and packages use **Kahlan** (`kahlan/kahlan`) for BDD testing (NOT PHPUnit/Pest by default), paired with **PHPStan** and **`blitz-php/coding-standard`** (`php-cs-fixer`).

> **Related skills**: `blitzphp-core` for coding conventions, `blitzphp-vollmacht` for `Vollmacht::actingAs()` auth testing.

## Reference Documents

| Reference | When to read |
|---|---|
| `references/kahlan-and-quality.md` | Full `kahlan-config.php`, `Boot::console/test`, Kahlan matchers/doubles, `.php-cs-fixer.dist.php`, `phpstan.neon.dist` |

---

## Core Rules (With Reasons)

1. **NEVER use `static function` for Kahlan `describe()`, `beforeEach()`, `afterEach()`, or `it()` closures** — Kahlan binds `$this` onto every suite/spec closure via `Closure::bind()`; `static` closures fail silently or throw `TypeError`!
2. **Exclude `spec/` from `php-cs-fixer`'s `static_lambda` rule** (matching `blitz-php/framework`'s `.php-cs-fixer.dist.php` which scans `src/` only) — prevents `composer cs:fix` from breaking Kahlan specs.
3. **Keep test helpers local to each `.spec.php` file** unless a dedicated `tests/_support` / `spec/support` bootstrap exists.
4. **Always clean up temporary files/directories in `afterEach()`** and test against isolated temp directories or dedicated testing DB groups.
5. **Run the full quality pipeline (`composer ci`) after final edits**: `@cs` (`php-cs-fixer --dry-run`), `@analyze` (`phpstan`), and `@test` (`kahlan`).

---

## Kahlan Spec Anatomy (`spec/Services/FeeService.spec.php`)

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

    it('computes percentage fee accurately', function () use (&$service): void {
        expect($service->calculate(10_000, 0.025))->toBe(250);
    });

    it('throws on negative amounts', function () use (&$service): void {
        expect(static fn () => $service->calculate(-100, 0.02))->toThrow(new InvalidArgumentException());
    });
});
```

---

## ❌ Anti-Patterns

- ❌ Writing `describe('Suite', static function (): void { ... })` or `it('...', static function ...)` in Kahlan specs.
- ❌ Writing PHPUnit `class FooTest extends TestCase` or Pest `test('...', fn () => ...)` when the project uses Kahlan `spec/*.spec.php`.
- ❌ Skipping `composer analyze` or `composer cs` before finishing a feature.
- ❌ Leaving ad-hoc `test.php` scripts in the project root instead of writing repeatable specs under `spec/`.
