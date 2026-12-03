---
name: blitzphp-inertia
description: Build Inertia.js applications in BlitzPHP using blitz-php/inertia, Inertia middleware, root views, hybrid Inertia+AJAX controllers, and Vite/Zygot integration.
---

# BlitzPHP + Inertia.js

## Setup & Middleware
1. Run `php klinge inertia:init` to publish `app/Config/inertia.php` and create `app/Middlewares/Inertia.php` extending `BlitzPHP\Inertia\Middleware`.
2. Register `App\Middlewares\Inertia::class` in `app/Config/middlewares.php` under `'globals'`.
3. Share lazy props in `app/Middlewares/Inertia.php`:
   ```php
   protected string $rootView = 'app';

   public function share(ServerRequestInterface $request): array
   {
       return array_merge(parent::share($request), [
           'user'  => static fn () => auth()->user(),
           'flash' => static fn () => session()->getFlashdata(),
       ]);
   }
   ```

## Root View (`app/Views/app.php`)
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

## Controller Patterns
- Standard page render: `return inertia('Admin/Dashboard', ['stats' => $stats]);`
- External / version redirect: `return inertia_location($url);`
- **Hybrid Inertia + AJAX datatable endpoint**:
  ```php
  if ($this->request->hasHeader('X-Inertia') || ! $this->request->ajax()) {
      return inertia('Admin/Users/Index', ['filters' => $filters]);
  }
  return $this->response->json($paginator->toArray());
  ```
- Note: `BlitzPHP\Inertia\Middleware` automatically turns 302 redirects on `PUT`/`PATCH`/`DELETE` into `303 See Other`.
