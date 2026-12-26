# Modular (`modules/`) & DDD (`domain/`) Architecture

## Dynamic Discovery in `app/Config/autoload.php`

BlitzPHP's `Autoloader` loads `app/Config/autoload.php` during `Boot::loadAutoloader()` — **before** routes, events, and Klinge commands are discovered. Registering namespaces dynamically there guarantees every subsystem (`Route`, `Console`, `Locator`, `Migrate`, `EventDiscover`) sees your modules in both Web and CLI modes.

```php
<?php

declare(strict_types=1);

use BlitzPHP\Filesystem\Fs;

$autoload = [
    'psr4' => [
        APP_NAMESPACE => APP_PATH,
    ],
    // ...
];

$modulesRoot = realpath(__DIR__ . '/../../modules');
if ($modulesRoot !== false) {
    foreach (Fs::directories($modulesRoot) as $dir) {
        $name = pathinfo($dir, PATHINFO_BASENAME);
        $autoload['psr4']['MyApp\\' . $name] = realpath($dir);
    }
}

return $autoload;
```

Alternatively, register modules statically in `composer.json` (`"MyApp\\Billing\\": "modules/Billing/"`) when you want IDE & PHPStan autoloading without extra runtime setup.

## Cross-Module Communication Rules

1. **Services as the public API**: Module A should call `ModuleB\Services\OrderService` (resolved via `service()` or `container()`), not reach into Module B's internal `Models/` or raw tables directly.
2. **Events for decoupled side effects**: Emit domain events via `event(...)` (or `service('event')->emit(...)`) and register listeners in `Listeners/` or `Config/events.php`.
3. **Scoped migrations**: Run or inspect a specific module's migrations with:
   ```bash
   php klinge migrate --namespace="MyApp\\Billing"
   ```
4. **Module views**: Reference views inside a module using the namespaced view path or relative view path configured by `Locator`:
   ```php
   return view('\MyApp\Billing\Views\invoices\show', ['invoice' => $invoice]);
   ```
