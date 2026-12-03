## Intégration Vite (`dimtrovich/blitzphp-vite`)

- `Dimtrovich\BlitzPHP\Vite\Decorator` s'auto-enregistre via `Config\Registrar::view()` et injecte automatiquement le HMR Vite en dev ou `WEBROOT . '.vite/manifest.json'` en production si `VITE_AUTO_INJECTING=true`.
- Variables `.env` : `VITE_AUTO_INJECTING`, `VITE_EXCLUDED_ROUTES='/api'`, `VITE_ORIGIN`, `VITE_PORT`, `VITE_BUILD_DIR`, `VITE_ENTRY_FILE` (`'main.ts'` en TypeScript), `VITE_RESOURCES_DIR` (`'src'` ou `'resources'`), `VITE_FRAMEWORK` (`'vue'|'react'|'svelte'|'none'`).
- Assurez-vous que `build.outDir` dans Vite correspond à `WEBROOT` (`public/` ou `dist/`).
- Pour une SPA, gardez `/api/*` dans `app/Routes/api.php` et ajoutez un catch-all dans `app/Routes/web.php` (`Route::get('/(:any)', 'HomeController::index')`).
- Commandes Klinge : `php klinge vite:init --framework=vue`, `php klinge vite:remove`.
