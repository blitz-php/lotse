## Vite Integration (`dimtrovich/blitzphp-vite`)

- `Dimtrovich\BlitzPHP\Vite\Decorator` auto-registers via `Config\Registrar::view()` and injects Vite HMR scripts in dev or `WEBROOT . '.vite/manifest.json'` assets in production whenever `VITE_AUTO_INJECTING=true`.
- Configure via `.env`: `VITE_AUTO_INJECTING`, `VITE_EXCLUDED_ROUTES='/api'`, `VITE_ORIGIN`, `VITE_PORT`, `VITE_BUILD_DIR`, `VITE_ENTRY_FILE` (set to `'main.ts'` for TypeScript projects!), `VITE_RESOURCES_DIR` (`'src'` or `'resources'`), `VITE_FRAMEWORK` (`'vue'|'react'|'svelte'|'none'`).
- Ensure Vite `build.outDir` aligns with your `WEBROOT` (`public/` or `dist/`) so `.vite/manifest.json` is found in production.
- For SPAs, keep `/api/*` routes in `app/Routes/api.php` and add a catch-all web route (`Route::get('/(:any)', 'HomeController::index')`) in `app/Routes/web.php` serving `<div id="app"></div>`.
- Klinge commands: `php klinge vite:init --framework=vue`, `php klinge vite:remove`.
