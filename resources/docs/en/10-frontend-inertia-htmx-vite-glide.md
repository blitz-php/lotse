# Frontend Integrations: Inertia, HTMX, Vite & Glide

## Inertia.js (`blitz-php/inertia`)
- Init: `php klinge inertia:init` publishes `app/Config/inertia.php` and `app/Middlewares/Inertia.php` (extend `BlitzPHP\Inertia\Middleware`, set `$rootView = 'app'`, share lazy closures in `share()`).
- Root view uses `<?= inertia()->head($page) ?>` and `<?= inertia()->app($page) ?>`.
- Hybrid Inertia + AJAX pattern: check `$this->request->hasHeader('X-Inertia') || ! $this->request->ajax()` before choosing `inertia(...)` vs `$this->response->json(...)`.

## HTMX (`dimtrovich/blitzphp-htmx`)
- Middleware: `Dimtrovich\BlitzPHP\Htmx\Middlewares\Htmx` shares `$isHTMXRequest` & `$isHTMXBoosted` with views.
- Controller trait: `Dimtrovich\BlitzPHP\Htmx\Traits\Controller` adds `$this->isHtmx()`, `$this->hxFlash()`, `$this->hxLocation()`, `$this->hxTriggerClientEvent()`, `$this->hxRedirect()`, `$this->hxRefresh()`, `$this->backHTMX()`.
- Switch layouts using `$isHTMXRequest` and update lists via `hx-swap-oob="true"`.

## Vite (`dimtrovich/blitzphp-vite`)
- `Decorator` auto-injects HMR or `WEBROOT . '.vite/manifest.json'` tags when `VITE_AUTO_INJECTING=true`.
- Exclude `/api` via `VITE_EXCLUDED_ROUTES='/api'`; set `VITE_ENTRY_FILE='main.ts'` for TypeScript SPAs.

## Glide (`dimtrovich/blitzphp-glide`)
- Helper `glide($path, $w, $h, $params)` + `GlideMiddleware` extending `FileViewer` with `.cache` storage.
