---
name: blitzphp-vite-vue
description: Construire des SPA BlitzPHP + Vue 3 / TypeScript + Vite avec dimtrovich/blitzphp-vite, routage API/Web séparé et injection automatique HMR/manifest.
---

# BlitzPHP + Vite + Vue 3 / TypeScript

## Configuration Vite (`dimtrovich/blitzphp-vite`)
- `Decorator` s'auto-enregistre via `Config\Registrar::view()` et injecte HMR (dev) ou `WEBROOT . '.vite/manifest.json'` (prod) lorsque `VITE_AUTO_INJECTING=true`.
- Variables `.env` recommandées :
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
- Alignez `build.outDir` de Vite avec `WEBROOT` (`public/` ou `dist/`) pour la production.
- La vue racine (`app/Views/app.php`) ne nécessite que `<div id="app"></div>`.

## Routage SPA (`app/Config/routing.php` + `app/Routes/`)
- Chargez `app/Routes/api.php` avant `app/Routes/web.php`.
- `app/Routes/api.php` : `Route::prefix('api')->middleware('api')->namespace('App\Controllers\Api')->group(...)`.
- `app/Routes/web.php` : route catch-all vers `HomeController::index` (`Route::get('/', ...); Route::get('/(:any)', ...);`) pour laisser Vue Router gérer la navigation client.
