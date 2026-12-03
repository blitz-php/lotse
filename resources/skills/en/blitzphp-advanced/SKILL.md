---
name: blitzphp-advanced
description: Advanced BlitzPHP architectures and extensibility — modular (modules/), DDD (domain/), dynamic PSR-4 discovery in app/Config/autoload.php, Config\Registrar, AbstractProvider, Services, Publisher, and package development. Activates on mentions of "modules/", "domain/", "Registrar", "AbstractProvider", "Publisher", "addNamespace", or "modular BlitzPHP".
version: 2.0.0
---

# BlitzPHP Advanced — Modular, DDD & Package Architecture

BlitzPHP inherits CodeIgniter 4's namespace-scanning engine (`Autoloader`, `Locator`, `Config\Registrar`) paired with PHP-DI service providers (`AbstractProvider`). Any PSR-4 namespace — whether a local `modules/` folder, a `domain/` bounded context, or a Composer package — automatically participates in route discovery, config merging, migrations, commands, and publishing.

> **Related skills**: `blitzphp-core` for core conventions, `blitzphp-api` for modular API surfaces.

## Reference Documents

| Reference | When to read |
|---|---|
| `references/modular-and-ddd.md` | `modules/` vs `domain/` setup, dynamic `app/Config/autoload.php`, cross-module boundaries |
| `references/registrars-providers-publishers.md` | Writing `Config\Registrar`, `Config\Services`, `AbstractProvider`, `Publisher`, package setup |

---

## Modular (`modules/`) vs DDD (`domain/`)

### Modular Layout (`modules/<ModuleName>/`)
Used when an app splits by feature/subsystem (e.g. `modules/Payment`, `modules/Merchant`, `modules/Admin`):
```text
modules/
└── Payment/
    ├── Commands/
    ├── Config/routes.php
    ├── Controllers/
    ├── Database/Migrations/
    ├── Enums/
    ├── Listeners/
    ├── Middlewares/
    ├── Models/
    ├── Resources/
    ├── Services/
    ├── Validations/
    └── Views/
```
Dynamic registration in `app/Config/autoload.php`:
```php
foreach (Fs::directories(__DIR__ . '/../../modules') as $dir) {
    $basename = pathinfo($dir, PATHINFO_BASENAME);
    $autoload['psr4']['MyApp\\' . $basename] = realpath($dir);
}
```

### DDD Layout (`domain/<BoundedContext>/`)
Used when domain contexts share global entities in `app/Entities/` while encapsulating context routes, controllers, query models, validations, and resources in `domain/<Context>/`:
```php
// app/Config/autoload.php
foreach (Fs::directories(__DIR__ . '/../../domain') as $dir) {
    $basename = pathinfo($dir, PATHINFO_BASENAME);
    $autoload['psr4']['Domain\\' . $basename] = realpath($dir);
}
```
And in `composer.json`: `"Domain\\": "domain/"` (plus `"App\\": "app/"`).

---

## Rules (With Reasons)

1. **Keep `Config/routes.php` self-contained per module/domain** — BlitzPHP auto-discovers `Config/routes.php` across every registered PSR-4 namespace when `composer.discover = true`, so `app/Config/routes.php` stays clean.
2. **Prefix module views and route names** — use `\MyModule\Views\widget\layout` or module-prefixed route names (`payment.checkout.show`) to avoid collisions across modules.
3. **Expose package/module defaults via `Config\Registrar`** — never force users to manually edit core config arrays when a `Config\Registrar` method (`middlewares()`, `config()`, `routes()`, `view()`, `toolbar()`) can auto-merge defaults.
4. **Understand the config merge priority**: Package defaults -> `Config\Registrar` -> `app/Config/*.php` -> `.env` overrides.

---

## Package & Extension Quick Reference

### `Config\Registrar`
```php
<?php

declare(strict_types=1);

namespace Acme\Billing\Config;

class Registrar
{
    public static function config(): array
    {
        return ['billing']; // publishes Config/billing.php via config:publish
    }

    public static function middlewares(): array
    {
        return [
            'aliases' => [
                'billing.webhook' => \Acme\Billing\Middlewares\VerifyWebhook::class,
            ],
        ];
    }
}
```

### `AbstractProvider` (`Providers/` or `Config/Providers`)
```php
<?php

declare(strict_types=1);

namespace Acme\Billing\Providers;

use BlitzPHP\Container\AbstractProvider;

class BillingProvider extends AbstractProvider
{
    public function register(): void
    {
        $this->container->set(GatewayInterface::class, fn () => new StripeGateway(config('billing.secret', '')));
    }
}
```

---

## ❌ Anti-Patterns

- ❌ Mixing `modules/` and `domain/` in the same project without an explicit architectural boundary.
- ❌ Requiring module routes manually via `require` inside `app/Config/routes.php` when `composer.discover` already loads `Config/routes.php` across PSR-4 namespaces.
- ❌ Putting business logic inside `Registrar` or `Services.php` — keep them pure wiring/factories.
- ❌ Registering runtime namespaces *after* `Console` has already run `discoverCommands()` when writing CLI commands.
