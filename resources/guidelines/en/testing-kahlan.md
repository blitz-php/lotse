## Testing with Kahlan (`spec/`)

- BlitzPHP applications and packages use **Kahlan** (`kahlan/kahlan`) with specs placed in `spec/*.spec.php`.
- `kahlan-config.php` at project root bootstraps the framework via `\BlitzPHP\Initializer\Boot::console($paths, $paths_config_file);` (or `Boot::test(...)`).
- Write BDD specs using `describe(...)`, `beforeEach(...)`, `afterEach(...)`, `it(...)`, and `expect(...)->toBe(...)` / `->toEqual(...)` / `->toContain(...)` / `->toThrow(...)`.
- Run tests with `composer test` (or `vendor/bin/kahlan`).
