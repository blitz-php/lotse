# Architecture Modulaire (`modules/`) & DDD (`domain/`)

## Découverte dynamique dans `app/Config/autoload.php`

L'`Autoloader` BlitzPHP charge `app/Config/autoload.php` lors de `Boot::loadAutoloader()` — **avant** la découverte des routes, des événements et des commandes Klinge. Tout namespace enregistré à cet endroit est donc visible en mode Web comme en mode CLI.

```php
<?php

declare(strict_types=1);

use BlitzPHP\Filesystem\Fs;

$autoload = [
    'psr4' => [
        APP_NAMESPACE => APP_PATH,
    ],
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

Il est également possible de déclarer les modules statiquement dans `composer.json` (`"MyApp\\Billing\\": "modules/Billing/"`) pour bénéficier d'un autoloading natif dans l'IDE et PHPStan.

## Règles de communication inter-modules

1. **Services comme façade publique** : un module A appelle `ModuleB\Services\OrderService` (via `service()` ou `container()`), jamais directement les modèles internes ou tables privées du module B.
2. **Événements pour le découplage** : émettez des événements métier via `event(...)` (ou `service('event')->emit(...)`) et placez les listeners dans `Listeners/`.
3. **Migrations ciblées** :
   ```bash
   php klinge migrate --namespace="MyApp\\Billing"
   ```
4. **Vues d'un module** :
   ```php
   return view('\MyApp\Billing\Views\invoices\show', ['invoice' => $invoice]);
   ```
