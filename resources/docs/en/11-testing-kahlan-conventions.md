# Testing (Kahlan) & Coding Standards

## Kahlan BDD Specs (`spec/`)
- BlitzPHP projects and packages use **Kahlan** (`kahlan/kahlan`) with specs placed in `spec/*.spec.php`.
- `kahlan-config.php` at project root initializes the framework (`Boot::console($paths, $paths_config_file)` or `Boot::test(...)`) and configures `--ff` and coverage filters.
- Write specs with `describe(...)`, `beforeEach(...)`, `it(...)`, and `expect(...)->toBe(...)`.

## Coding Standard & Static Analysis
- `declare(strict_types=1);` at the top of every PHP file.
- `BlitzPHP\CodingStandard\Blitz` enforces strict types, `void` return types, and consistent docblocks/formatting.
- Run:
  - `composer test` (`kahlan`)
  - `composer analyze` (`phpstan analyse`)
  - `composer cs` / `composer cs:fix` (`php-cs-fixer`)
