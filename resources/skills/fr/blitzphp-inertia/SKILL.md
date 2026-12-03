---
name: blitzphp-inertia
description: Développer des applications Inertia.js avec blitz-php/inertia, le middleware Inertia, les vues racines, le pattern hybride Inertia+AJAX et Vite/Zygot.
---

# BlitzPHP + Inertia.js

## Initialisation & Middleware
1. Exécutez `php klinge inertia:init` pour publier `app/Config/inertia.php` et créer `app/Middlewares/Inertia.php` (étendant `BlitzPHP\Inertia\Middleware`).
2. Enregistrez `App\Middlewares\Inertia::class` dans `app/Config/middlewares.php` (`'globals'`).
3. Partagez vos props paresseuses dans `share(ServerRequestInterface $request): array`.

## Vue racine (`app/Views/app.php`)
```php
<!DOCTYPE html>
<html>
<head>
    <meta name="csrf-token" content="<?= csrf_token() ?>">
    <?= inertia()->head($page) ?>
</head>
<body>
    <?= inertia()->app($page) ?>
</body>
</html>
```

## Patterns de contrôleurs
- Page standard : `return inertia('Admin/Dashboard', ['stats' => $stats]);`
- Redirection externe : `return inertia_location($url);`
- **Pattern hybride Inertia + AJAX** :
  ```php
  if ($this->request->hasHeader('X-Inertia') || ! $this->request->ajax()) {
      return inertia('Admin/Users/Index', ['filters' => $filters]);
  }
  return $this->response->json($paginator->toArray());
  ```
- Les redirections `PUT`/`PATCH`/`DELETE` sont converties automatiquement en `303 See Other` par le middleware Inertia.
