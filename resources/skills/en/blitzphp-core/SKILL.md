---
name: blitzphp-core
description: Core BlitzPHP framework architecture (standard, modular, DDD), bootstrap lifecycle, container services, Config\Registrar, localization, NativeAdapter views, and Klinge CLI conventions.
---

# BlitzPHP Core Development

## Architecture Modes
BlitzPHP applications follow one of three layouts — always match the existing project layout:
- **Standard**: `app/` (`Commands/`, `Config/`, `Controllers/`, `Database/`, `Entities/`, `Helpers/`, `Listeners/`, `Middlewares/`, `Models/`, `Services/`, `Translations/`, `Views/`) + `boot/`, `public/`, `storage/`, `spec/`, `klinge`.
- **Modular (`modules/<Name>/`)**: self-contained modules with `Config/routes.php`, `Controllers/`, `Models/`, `Validations/`, `Resources/`, `Services/`, `Views/`, registered dynamically in `app/Config/autoload.php`.
- **DDD (`domain/<Context>/`)**: bounded contexts under `domain/<Context>/`, with shared entities in `app/Entities/`.

## Essential Runtime APIs
- `service('name', ...$params)` / `single_service(...)` / `container($key)`
- `config('file.key', $default)` — **always** pass a default on optional lookups (`config('missing')` throws `ConfigException`).
- `model(MyModel::class)` — cached repository instance.
- `request()`, `response()`, `redirect()`, `view($name, $data)`, `esc($val)`, `__($key, $args)`, `route($name, ...$params)`.

## Critical Locale Rule
- **NEVER** call `$this->request->setLocale(...)`.
- Always use: `service('translator')->setLocale($locale);`.
- Translations live in `app/Translations/<locale>/App.php`.

## NativeAdapter Views
```php
<?php $this->extend('layouts/app'); ?>
<?php $this->section('title', 'Dashboard'); ?>
<?php $this->start('content'); ?>
    <h1><?= esc($title) ?></h1>
<?php $this->end(); ?>
```
In the parent layout, render child views with `<?php $this->renderView(); ?>` and preserve query parameters in locale links using `request()->fullUrlWithQuery(['lang' => 'en'])`.

## Packages & Auto-Discovery
- Publishable configs & middlewares: `Config\Registrar` (`config()`, `middlewares()`, `routes()`, `view()`, `toolbar()`).
- Services: `Config\Services extends BaseServices`.
- Providers: `Providers/* extends BlitzPHP\Container\AbstractProvider`.
