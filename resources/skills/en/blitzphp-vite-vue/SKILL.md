---
name: blitzphp-vite-vue
description: Build SPAs with BlitzPHP + Vue 3 / TypeScript + Vite using dimtrovich/blitzphp-vite, split API/Web routes, and auto-injected HMR/manifest assets.
---

# BlitzPHP + Vite + Vue 3 / TypeScript

## Vite Setup (`dimtrovich/blitzphp-vite`)
- `Decorator` auto-registers via `Config\Registrar::view()` and injects Vite HMR scripts (dev) or `WEBROOT . '.vite/manifest.json'` tags (prod) into HTML responses when `VITE_AUTO_INJECTING=true`.
- Recommended `.env` keys:
  ```env
  VITE_AUTO_INJECTING = true
  VITE_EXCLUDED_ROUTES = '/api'
  VITE_ORIGIN = 'http://localhost:5173'
  VITE_PORT = 5173
  VITE_BUILD_DIR = 'build'
  VITE_ENTRY_FILE = 'main.ts'
  VITE_RESOURCES_DIR = 'src'
  VITE_FRAMEWORK = 'vue'
  ```
- Align Vite's `build.outDir` with BlitzPHP `WEBROOT` (`public/` or `dist/`) so `.vite/manifest.json` resolves in production.
- Root view (`app/Views/app.php`) only requires `<div id="app"></div>`.

## SPA Routing (`app/Config/routing.php` + `app/Routes/`)
- Load `app/Routes/api.php` before `app/Routes/web.php`.
- `app/Routes/api.php`: `Route::prefix('api')->middleware('api')->namespace('App\Controllers\Api')->group(...)`.
- `app/Routes/web.php`: catch-all route to `HomeController::index` (`Route::get('/', ...); Route::get('/(:any)', ...);`) so Vue Router handles client-side navigation.
- Note: if `VITE_EXCLUDED_ROUTES` does not exclude `/api`, `Decorator` will try to decorate non-JSON responses or fail when Vite is down.
