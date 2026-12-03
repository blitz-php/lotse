---
name: blitzphp-testing
description: Write and run BlitzPHP tests and quality checks using Kahlan BDD specs (spec/*.spec.php), PHPStan, and blitz-php/coding-standard.
---

# BlitzPHP Testing & Quality Assurance

## Kahlan BDD Specs (`spec/`)
- Specs reside in `spec/` and end with `.spec.php`.
- `kahlan-config.php` at project root initializes the BlitzPHP environment:
  ```php
  // Boot framework when testing full application components
  \BlitzPHP\Initializer\Boot::console($paths, $paths_config_file);
  ```
- Structure specs cleanly:
  ```php
  <?php

  declare(strict_types=1);

  use function Kahlan\describe;
  use function Kahlan\expect;
  use function Kahlan\it;

  describe('OrderService', function (): void {
      it('computes totals accurately', function (): void {
          expect(100 + 20)->toBe(120);
      });
  });
  ```

## Quality Scripts
Run these after implementing changes:
- `composer test` (`kahlan`)
- `composer analyze` (`phpstan analyse`)
- `composer cs` (`php-cs-fixer fix --dry-run --diff`) or `composer cs:fix`
- Always add `declare(strict_types=1);` and explicit return types (`: void`, etc.) to match `BlitzPHP\CodingStandard\Blitz`.
