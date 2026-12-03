---
name: blitzphp-inertia
description: Applications Inertia.js full-stack avec BlitzPHP via blitz-php/inertia (inspiré de Laravel Inertia) — inertia:init, middleware Inertia, props paresseuses partagées, vue racine, pattern hybride Inertia+AJAX, redirections 303 et intégration Vite/Zygot. S'active sur "Inertia", "inertia()", "inertia_location", "X-Inertia", "inertia:init" ou "Zygot".
version: 2.0.0
---

# BlitzPHP + Inertia.js (`blitz-php/inertia`) — Référence

`blitz-php/inertia` implémente le protocole Inertia.js côté serveur dans BlitzPHP (`Vary: X-Inertia`, rechargement de version via `inertia_location()`, conversion automatique des redirections `PUT`/`PATCH`/`DELETE` en `303 See Other`, et support SSR).

> **Skills associés** : `blitzphp-vite-vue` pour le bundling Vite & Vue 3, `blitzphp-core` pour le routage & les middlewares.

## Documents de référence

| Référence | Quand la lire |
|---|---|
| `references/frontend-and-hybrid-patterns.md` | `createInertiaApp` Vue 3, résolution modulaire des layouts, `dimtrovich/zygot`, contrôleurs hybrides Inertia+AJAX |

---

## Règles essentielles (avec justification)

1. **Enregistrez `App\Middlewares\Inertia` (étendant `BlitzPHP\Inertia\Middleware`) dans `app/Config/middlewares.php` sous `'globals'`** — garantit l'en-tête `Vary: X-Inertia`, le partage des erreurs/`flash`/`user`, et les redirections `303`.
2. **Enveloppez les données dynamiques dans des closures paresseuses dans `share()`** (`'user' => fn () => auth()->user()`) — évite d'exécuter des requêtes DB/auth inutiles.
3. **Rendez la page racine via `inertia()->head($page)` et `inertia()->app($page)`** dans `app/Views/app.php` — `NativeAdapter` ne possède pas les directives Blade `@inertia`.
4. **Ne renvoyez jamais `inertia(...)` à une requête AJAX de datatable** — utilisez la garde `hasHeader('X-Inertia') || ! $this->request->ajax()` lorsqu'un même endpoint sert la page et ses données asynchrones.
5. **Utilisez `inertia_location($url)` pour les redirections externes**, jamais `redirect()->to()` vers un autre domaine.

---

## Initialisation & Pattern Serveur

```bash
php klinge inertia:init   # Publie app/Config/inertia.php et crée app/Middlewares/Inertia.php
```

### `app/Middlewares/Inertia.php`
```php
<?php

declare(strict_types=1);

namespace App\Middlewares;

use BlitzPHP\Inertia\Middleware;
use Psr\Http\Message\ServerRequestInterface;

class Inertia extends Middleware
{
    protected string $rootView = 'app';

    public function version(ServerRequestInterface $request): ?string
    {
        return parent::version($request);
    }

    public function share(ServerRequestInterface $request): array
    {
        return array_merge(parent::share($request), [
            'auth' => [
                'user' => static fn () => function_exists('auth') && auth()->loggedIn() ? auth()->user() : null,
            ],
            'flash' => static fn () => session()->getFlashdata(),
        ]);
    }
}
```

### Vue racine (`app/Views/app.php`)
```php
<!DOCTYPE html>
<html lang="<?= esc(service('translator')->getLocale()) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?= csrf_token() ?>">
    <?= inertia()->head($page) ?>
</head>
<body>
    <?= inertia()->app($page) ?>
</body>
</html>
```

### Actions de contrôleur
```php
public function index(): ResponseInterface
{
    return inertia('Admin/Formations/Index', [
        'filters' => $this->request->query(),
    ]);
}

public function store(): ResponseInterface
{
    $input = $this->validate(StoreFormationValidation::class);
    $this->service->create($input->all());

    return redirect()->route('admin.formations.index')->with('success', __('Créé avec succès.'));
}
```

---

## ❌ Anti-patterns

- ❌ Écrire `@inertia` / `@inertiaHead` dans un gabarit PHP `NativeAdapter`.
- ❌ Charger des requêtes lourdes de manière eager dans `Inertia::share()` sans closure `fn () => ...`.
- ❌ Forcer un statut `302` à la main sur `DELETE`/`PUT` au lieu de laisser `BlitzPHP\Inertia\Middleware` renvoyer `303`.
- ❌ Se fier au README d'origine de `blitz-php/inertia` (c'est un stub non édité de HTTP-Client).
