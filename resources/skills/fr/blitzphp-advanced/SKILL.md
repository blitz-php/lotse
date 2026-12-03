---
name: blitzphp-advanced
description: Architectures avancées et extensibilité BlitzPHP — architecture modulaire (modules/), DDD (domain/), découverte PSR-4 dynamique dans app/Config/autoload.php, Config\Registrar, AbstractProvider, Services, Publisher et création de packages. S'active sur "modules/", "domain/", "Registrar", "AbstractProvider", "Publisher", "addNamespace" ou "modulaire".
version: 2.0.0
---

# BlitzPHP Avancé — Modulaire, DDD & Packages

BlitzPHP hérite du moteur de découverte par namespaces de CodeIgniter 4 (`Autoloader`, `Locator`, `Config\Registrar`) combiné aux fournisseurs PHP-DI (`AbstractProvider`). Tout namespace PSR-4 — module local sous `modules/`, contexte métier sous `domain/` ou package Composer — participe automatiquement aux routes, configurations, migrations, commandes Klinge et publications.

> **Skills associés** : `blitzphp-core` pour les conventions de base, `blitzphp-api` pour les surfaces d'API modulaires.

## Documents de référence

| Référence | Quand la lire |
|---|---|
| `references/modular-and-ddd.md` | `modules/` vs `domain/`, `app/Config/autoload.php` dynamique, frontières inter-modules |
| `references/registrars-providers-publishers.md` | Écrire `Config\Registrar`, `Config\Services`, `AbstractProvider`, `Publisher` |

---

## Modulaire (`modules/`) vs DDD (`domain/`)

### Architecture Modulaire (`modules/<NomModule>/`)
Utilisée lorsque l'application est découpée par fonctionnalité (`modules/Payment`, `modules/Merchant`, `modules/Admin`) :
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
Enregistrement dynamique dans `app/Config/autoload.php` :
```php
foreach (Fs::directories(__DIR__ . '/../../modules') as $dir) {
    $basename = pathinfo($dir, PATHINFO_BASENAME);
    $autoload['psr4']['MyApp\\' . $basename] = realpath($dir);
}
```

### Architecture DDD (`domain/<Contexte>/`)
Les contextes métier vivent sous `domain/<Contexte>/` (`Config/routes.php`, `Controllers/`, `Models/`, `Resources/`, `Validations/`, `Services/`), tandis que les entités partagées résident dans `app/Entities/` :
```php
// app/Config/autoload.php
foreach (Fs::directories(__DIR__ . '/../../domain') as $dir) {
    $basename = pathinfo($dir, PATHINFO_BASENAME);
    $autoload['psr4']['Domain\\' . $basename] = realpath($dir);
}
```
Et dans `composer.json` : `"Domain\\": "domain/"` (en plus de `"App\\": "app/"`).

---

## Règles (avec justification)

1. **Gardez `Config/routes.php` autonome par module/domaine** — BlitzPHP découvre automatiquement `Config/routes.php` dans chaque namespace PSR-4 quand `composer.discover = true`.
2. **Préfixez les vues et noms de routes des modules** — utilisez `\MonModule\Views\widget\layout` ou des noms préfixés (`payment.checkout.show`) pour éviter toute collision.
3. **Exposez les valeurs par défaut d'un package via `Config\Registrar`** — fusion automatique des middlewares, configs publiables, routes et décorateurs sans modification manuelle.
4. **Connaissez l'ordre de priorité de configuration** : Défauts package -> `Config\Registrar` -> `app/Config/*.php` -> surcharges `.env`.

---

## Aide-mémoire Package & Extension

### `Config\Registrar`
```php
<?php

declare(strict_types=1);

namespace Acme\Billing\Config;

class Registrar
{
    public static function config(): array
    {
        return ['billing']; // publie Config/billing.php via config:publish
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

### `AbstractProvider` (`Providers/` ou `Config/Providers`)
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

## ❌ Anti-patterns

- ❌ Mélanger `modules/` et `domain/` dans un même projet sans frontière explicite.
- ❌ Faire des `require` manuels de routes de modules dans `app/Config/routes.php` alors que `composer.discover` les charge déjà.
- ❌ Mettre de la logique métier dans `Registrar` ou `Services.php`.
- ❌ Enregistrer des namespaces dynamiques *après* la phase `Console::discoverCommands()` pour des commandes CLI.
