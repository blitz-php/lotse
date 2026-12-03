# Intégrations Frontend : Inertia, HTMX, Vite & Glide

## Inertia.js (`blitz-php/inertia`)
- Init : `php klinge inertia:init` publie `app/Config/inertia.php` et crée `app/Middlewares/Inertia.php` (étendez `BlitzPHP\Inertia\Middleware`, définissez `$rootView = 'app'` et partagez des closures dans `share()`).
- La vue racine utilise `<?= inertia()->head($page) ?>` et `<?= inertia()->app($page) ?>`.
- Pattern hybride Inertia + AJAX : testez `$this->request->hasHeader('X-Inertia') || ! $this->request->ajax()` avant de choisir `inertia(...)` vs `$this->response->json(...)`.

## HTMX (`dimtrovich/blitzphp-htmx`)
- Middleware : `Dimtrovich\BlitzPHP\Htmx\Middlewares\Htmx` partage `$isHTMXRequest` et `$isHTMXBoosted` avec les vues.
- Trait contrôleur : `Dimtrovich\BlitzPHP\Htmx\Traits\Controller` fournit `$this->isHtmx()`, `$this->hxFlash()`, `$this->hxLocation()`, `$this->hxTriggerClientEvent()`, `$this->hxRedirect()`, `$this->hxRefresh()`, `$this->backHTMX()`.
- Adaptez le layout selon `$isHTMXRequest` et mettez à jour les listes avec `hx-swap-oob="true"`.

## Vite (`dimtrovich/blitzphp-vite`)
- `Decorator` injecte automatiquement HMR ou `WEBROOT . '.vite/manifest.json'` lorsque `VITE_AUTO_INJECTING=true`.
- Excluez `/api` via `VITE_EXCLUDED_ROUTES='/api'` ; définissez `VITE_ENTRY_FILE='main.ts'` pour TypeScript.

## Glide (`dimtrovich/blitzphp-glide`)
- Helper `glide($path, $w, $h, $params)` + `GlideMiddleware` étendant `FileViewer` avec cache `.cache`.
