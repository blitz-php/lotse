---
name: blitzphp-testing
description: Écrire et exécuter des tests BDD Kahlan (spec/*.spec.php), l'analyse statique PHPStan et le formatage blitz-php/coding-standard.
---

# Tests & Qualité dans BlitzPHP

## Specs BDD Kahlan (`spec/`)
- Les fichiers de tests vivent dans `spec/` et se terminent par `.spec.php`.
- `kahlan-config.php` à la racine amorce le framework via `\BlitzPHP\Initializer\Boot::console($paths, $paths_config_file);` (ou `Boot::test(...)`).
- Exemple :
  ```php
  <?php

  declare(strict_types=1);

  use function Kahlan\describe;
  use function Kahlan\expect;
  use function Kahlan\it;

  describe('OrderService', function (): void {
      it('calcule correctement le total', function (): void {
          expect(100 + 20)->toBe(120);
      });
  });
  ```

## Commandes de vérification
- `composer test` (`kahlan`)
- `composer analyze` (`phpstan analyse`)
- `composer cs` (`php-cs-fixer fix --dry-run --diff`) ou `composer cs:fix`
- Ajoutez toujours `declare(strict_types=1);` et les types de retour (`: void`, etc.) conformes à `BlitzPHP\CodingStandard\Blitz`.
