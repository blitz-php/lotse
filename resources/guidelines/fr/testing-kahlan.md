## Tests avec Kahlan (`spec/`)

- Les applications et packages BlitzPHP utilisent **Kahlan** (`kahlan/kahlan`) avec les specs dans `spec/*.spec.php`.
- Le fichier `kahlan-config.php` à la racine amorce le framework via `\BlitzPHP\Initializer\Boot::console($paths, $paths_config_file);` (ou `Boot::test(...)`).
- Rédigez des specs BDD avec `describe(...)`, `beforeEach(...)`, `afterEach(...)`, `it(...)` et `expect(...)->toBe(...)` / `->toEqual(...)` / `->toContain(...)` / `->toThrow(...)`.
- Lancez les tests via `composer test` (ou `vendor/bin/kahlan`).
