## Coding Conventions & Quality

- Always include `declare(strict_types=1);` at the top of every PHP file.
- Use strict PHP 8.2+ scalar, union, nullable, and `void` return type declarations (`BlitzPHP\CodingStandard\Blitz`).
- Keep controllers thin: delegate business logic to `Services/`, validation to `DataValidation` classes, persistence to `Models/` or `Entities/`, and API formatting to `Resource` classes.
- Never interpolate untrusted input into SQL (`query()` must use bindings or Query Builder) or HTML views (always use `esc()`).
- Run project quality scripts when present: `composer test` (Kahlan), `composer analyze` (PHPStan), `composer cs` / `composer cs:fix` (PHP-CS-Fixer).
