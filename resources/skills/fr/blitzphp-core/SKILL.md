---
name: blitzphp-core
description: Architecture cœur BlitzPHP (standard, modulaire, DDD), cycle de vie, services, Config\Registrar, localisation, vues NativeAdapter et CLI Klinge.
---

# Développement Cœur BlitzPHP

## Modes d'architecture
Les applications BlitzPHP suivent l'une des trois structures suivantes :
- **Standard** : `app/` (`Commands/`, `Config/`, `Controllers/`, `Database/`, `Entities/`, `Helpers/`, `Listeners/`, `Middlewares/`, `Models/`, `Services/`, `Translations/`, `Views/`) + `boot/`, `public/`, `storage/`, `spec/`, `klinge`.
- **Modulaire (`modules/<Nom>/`)** : modules autonomes avec `Config/routes.php`, `Controllers/`, `Models/`, `Validations/`, `Resources/`, `Services/`, `Views/`, enregistrés dans `app/Config/autoload.php`.
- **DDD (`domain/<Contexte>/`)** : contextes métier sous `domain/<Contexte>/`, entités partagées sous `app/Entities/`.

## APIs globales essentielles
- `service('nom', ...$params)` / `single_service(...)` / `container($cle)`
- `config('fichier.cle', $defaut)` — passez **toujours** une valeur par défaut lors des lectures optionnelles (`config('absente')` lève `ConfigException`).
- `model(MonModele::class)` — instance de repository mise en cache.
- `request()`, `response()`, `redirect()`, `view($nom, $data)`, `esc($val)`, `__($cle, $args)`, `route($nom, ...$params)`.

## Règle critique sur la locale
- **NE JAMAIS** appeler `$this->request->setLocale(...)`.
- Utilisez toujours : `service('translator')->setLocale($locale);`.
- Les traductions résident dans `app/Translations/<locale>/App.php`.

## Vues `NativeAdapter`
```php
<?php $this->extend('layouts/app'); ?>
<?php $this->section('title', 'Tableau de bord'); ?>
<?php $this->start('content'); ?>
    <h1><?= esc($title) ?></h1>
<?php $this->end(); ?>
```
Dans le layout parent, rendez la vue enfant via `<?php $this->renderView(); ?>` et préservez les paramètres de requête lors d'un changement de langue avec `request()->fullUrlWithQuery(['lang' => 'fr'])`.
