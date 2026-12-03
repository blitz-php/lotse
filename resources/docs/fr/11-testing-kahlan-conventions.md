# Tests (Kahlan) & Standards de code

## Specs BDD Kahlan (`spec/`)
- Les projets et packages BlitzPHP utilisent **Kahlan** (`kahlan/kahlan`) avec les fichiers `spec/*.spec.php`.
- `kahlan-config.php` à la racine amorce le framework (`Boot::console($paths, $paths_config_file)` ou `Boot::test(...)`) et configure `--ff` ainsi que les filtres de couverture.
- Rédigez les specs avec `describe(...)`, `beforeEach(...)`, `it(...)` et `expect(...)->toBe(...)`.

## Standard de code & Analyse statique
- `declare(strict_types=1);` au début de chaque fichier PHP.
- `BlitzPHP\CodingStandard\Blitz` impose le typage strict, le retour `void` explicite et un formatage homogène.
- Commandes :
  - `composer test` (`kahlan`)
  - `composer analyze` (`phpstan analyse`)
  - `composer cs` / `composer cs:fix` (`php-cs-fixer`)
