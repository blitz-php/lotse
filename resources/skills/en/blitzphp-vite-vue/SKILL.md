---
name: blitzphp-vite-vue
description: Build SPAs and asset pipelines in BlitzPHP using dimtrovich/blitzphp-vite (Vue 3, TypeScript, React, Svelte, HMR, manifest auto-injection), split api/web catch-all routes, and dimtrovich/blitzphp-glide image transformations. Activates on mentions of "Vite", "blitzphp-vite", "VITE_AUTO_INJECTING", "Vue", "TypeScript", "Glide", "glide()", or "GlideMiddleware".
version: 2.0.0
---

# BlitzPHP + Vite + Vue 3 / TypeScript & Glide — Reference

`dimtrovich/blitzphp-vite` (`^2.0`) auto-injects Vite HMR scripts in development and compiled `.vite/manifest.json` assets in production using `Dimtrovich\BlitzPHP\Vite\Decorator` (auto-registered via `Config\Registrar::view()`). Paired with split `app/Routes/{api,web}.php` and `dimtrovich/blitzphp-glide`, it powers modern BlitzPHP SPAs cleanly.

> **Related skills**: `blitzphp-core` for routing & views, `blitzphp-api` for the backend JSON endpoints, `blitzphp-inertia` if using Inertia instead of standalone SPA.

## Reference Documents

| Reference | When to read |
|---|---|
| `references/spa-vite-and-glide.md` | Full `.env` flags, `vite.config.ts`, catch-all SPA routing, Axios `unwrap()`, `blitzphp-glide` setup |

---

## Core Rules (With Reasons)

1. **Always exclude `/api` in `VITE_EXCLUDED_ROUTES='/api'`** — prevents `Decorator` from inspecting or failing on API routes when Vite dev server is stopped.
2. **Match `VITE_ENTRY_FILE` and `build.outDir` to your actual files and `WEBROOT`** — `Vite::$manifest` reads `WEBROOT . '.vite/manifest.json'`. In TypeScript Vue SPAs, set `VITE_ENTRY_FILE='main.ts'` (the starterkit `.env.example` leaves `'main.js'` — update it!).
3. **Register `app/Routes/api.php` before `app/Routes/web.php` in `app/Config/routing.php`** — ensures `/api/*` resolves before the SPA catch-all `Route::get('/(:any)', 'HomeController::index')`.
4. **Keep `app/Views/app.php` minimal (`<div id="app"></div>`)** — `Decorator` wraps `<body>` in `<div id="app">` if missing and injects `<script data-vite>` / `<link data-vite>` automatically.

---

## Quick Setup

```bash
php klinge vite:init --framework=vue
```

### `.env` Configuration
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

### `composer.json` Dev Script
```json
"scripts": {
    "dev": "npx concurrently -k \"php klinge serve\" \"npm run dev\""
}
```

---

## ❌ Anti-Patterns

- ❌ Leaving `VITE_EXCLUDED_ROUTES` empty on an app that also serves `/api/*` JSON routes.
- ❌ Pointing Vite `build.outDir` to `dist/` while BlitzPHP `WEBROOT` still points to `public/` without copying or updating `WEBROOT` (causes `Vite::isReady()` to throw an Exception in production).
- ❌ Putting the catch-all `Route::get('/(:any)', ...)` before `api.php` routes.
- ❌ Manually hardcoding `<script src="http://localhost:5173/...">` when `VITE_AUTO_INJECTING=true` is enabled.
