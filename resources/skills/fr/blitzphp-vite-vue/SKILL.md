---
name: blitzphp-vite-vue
description: Construire des SPA et pipelines d'assets BlitzPHP avec dimtrovich/blitzphp-vite (Vue 3, TypeScript, React, Svelte, HMR, injection automatique manifest), routes api/web séparées et traitement d'images dimtrovich/blitzphp-glide. S'active sur "Vite", "blitzphp-vite", "VITE_AUTO_INJECTING", "Vue", "TypeScript", "Glide", "glide()" ou "GlideMiddleware".
version: 2.0.0
---

# BlitzPHP + Vite + Vue 3 / TypeScript & Glide — Référence

`dimtrovich/blitzphp-vite` (`^2.0`) injecte automatiquement les scripts HMR Vite en développement et les assets compilés de `.vite/manifest.json` en production via `Dimtrovich\BlitzPHP\Vite\Decorator` (auto-enregistré par `Config\Registrar::view()`). Combiné à `app/Routes/{api,web}.php` et `dimtrovich/blitzphp-glide`, il forme la base des SPA BlitzPHP modernes.

> **Skills associés** : `blitzphp-core` pour le routage & les vues, `blitzphp-api` pour les endpoints JSON, `blitzphp-inertia` si vous utilisez Inertia plutôt qu'une SPA autonome.

## Documents de référence

| Référence | Quand la lire |
|---|---|
| `references/spa-vite-and-glide.md` | Clés `.env`, `vite.config.ts`, routage catch-all SPA, `unwrap()` Axios, configuration `blitzphp-glide` |

---

## Règles essentielles (avec justification)

1. **Excluez toujours `/api` dans `VITE_EXCLUDED_ROUTES='/api'`** — empêche `Decorator` d'intercepter les routes API ou de planter quand le serveur Vite est éteint.
2. **Alignez `VITE_ENTRY_FILE` et `build.outDir` avec vos fichiers et `WEBROOT`** — `Vite::$manifest` lit `WEBROOT . '.vite/manifest.json'`. Pour une SPA Vue TypeScript, mettez `VITE_ENTRY_FILE='main.ts'` (le `.env.example` du starterkit contient encore `'main.js'`).
3. **Chargez `app/Routes/api.php` avant `app/Routes/web.php` dans `app/Config/routing.php`** — garantit que `/api/*` matche avant le catch-all `Route::get('/(:any)', 'HomeController::index')`.
4. **Gardez `app/Views/app.php` minimal (`<div id="app"></div>`)** — `Decorator` enveloppe `<body>` dans `<div id="app">` si absent et injecte `<script data-vite>` / `<link data-vite>`.

---

## Installation rapide

```bash
php klinge vite:init --framework=vue
```

### Configuration `.env`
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

### Script `dev` dans `composer.json`
```json
"scripts": {
    "dev": "npx concurrently -k \"php klinge serve\" \"npm run dev\""
}
```

---

## ❌ Anti-patterns

- ❌ Laisser `VITE_EXCLUDED_ROUTES` vide sur une application exposant des routes `/api/*`.
- ❌ Pointer `build.outDir` de Vite vers `dist/` alors que `WEBROOT` pointe encore vers `public/` sans mise à jour (provoque une exception `Vite::isReady()` en production).
- ❌ Placer le catch-all `Route::get('/(:any)', ...)` avant les routes `api.php`.
- ❌ Écrire en dur `<script src="http://localhost:5173/...">` lorsque `VITE_AUTO_INJECTING=true` est activé.
