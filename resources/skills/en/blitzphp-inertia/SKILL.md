---
name: blitzphp-inertia
description: Full-stack Inertia.js apps in BlitzPHP via blitz-php/inertia (Laravel Inertia-inspired) — inertia:init, Inertia middleware, lazy shared props, root view, hybrid Inertia+AJAX datatables, 303 redirects, and Zygot/Vite integration. Activates on mentions of "Inertia", "inertia()", "inertia_location", "X-Inertia", "inertia:init", or "Zygot".
version: 2.0.0
---

# BlitzPHP + Inertia.js (`blitz-php/inertia`) — Reference

`blitz-php/inertia` brings Inertia.js server-side rendering and protocol handling to BlitzPHP (`Vary: X-Inertia`, asset version reloads via `inertia_location()`, automatic `303 See Other` redirects on `PUT`/`PATCH`/`DELETE`, and SSR gateway support).

> **Related skills**: `blitzphp-vite-vue` for Vite asset bundling & Vue 3 setup, `blitzphp-core` for routing & middlewares.

## Reference Documents

| Reference | When to read |
|---|---|
| `references/frontend-and-hybrid-patterns.md` | Vue 3 `createInertiaApp`, modular layout resolution, `dimtrovich/zygot` route helper, hybrid Inertia+AJAX controllers |

---

## Core Rules (With Reasons)

1. **Register `App\Middlewares\Inertia` (extending `BlitzPHP\Inertia\Middleware`) in `app/Config/middlewares.php` `'globals'`** — ensures every request receives `Vary: X-Inertia`, shared `errors`, `user`, `flash`, and automatic `303` redirects.
2. **Use lazy closures in `share()` for dynamic per-request data** (`'user' => fn () => auth()->user()`) — prevents running DB/auth queries on asset or non-Inertia responses.
3. **Render the Inertia root page via `inertia()->head($page)` and `inertia()->app($page)`** inside `app/Views/app.php` — BlitzPHP `NativeAdapter` does not have Blade `@inertia` directives unless Blade adapter is enabled.
4. **Never return raw `inertia(...)` to an AJAX datatable fetch** — use the hybrid `hasHeader('X-Inertia') || ! $this->request->ajax()` guard when an endpoint serves both the page shell and async table data.
5. **Use `inertia_location($url)` for external redirects or hard reloads**, never plain `redirect()->to()` across different domains.

---

## Setup & Server-Side Pattern

```bash
php klinge inertia:init   # Publishes app/Config/inertia.php and app/Middlewares/Inertia.php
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

### Root View (`app/Views/app.php`)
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

### Controller Actions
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

    return redirect()->route('admin.formations.index')->with('success', __('Created.'));
}
```

---

## ❌ Anti-Patterns

- ❌ Putting `@inertia` / `@inertiaHead` Blade directives inside a `NativeAdapter` `.php` template.
- ❌ Eagerly querying heavy models inside `Inertia::share()` without wrapping them in a closure `fn () => ...`.
- ❌ Returning `302` manually on `DELETE`/`PUT` instead of letting `BlitzPHP\Inertia\Middleware` convert it to `303`.
- ❌ Relying on `blitz-php/inertia`'s stub README (it is an unedited HTTP-client stub; rely on this skill).
