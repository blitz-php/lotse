## HTMX Integration (`dimtrovich/blitzphp-htmx`)

- **Middleware**: Apply `Dimtrovich\BlitzPHP\Htmx\Middlewares\Htmx` to your web/admin middleware group. It shares `$isHTMXRequest` and `$isHTMXBoosted` with all views and attaches `htmx`, `htmx-boosted`, `htmx-trigger` request attributes.
- **Controller Trait**: Use `Dimtrovich\BlitzPHP\Htmx\Traits\Controller` in your web/admin base controller:
  - Inspect requests: `$this->isHtmx()`, `$this->isBoosted()`, `$this->hxTarget()`, `$this->hxTrigger()`.
  - Emit HTMX responses: `$this->hxFlash('Saved!', 'success')`, `$this->hxLocation(path: ..., target: '#hx-page-container', select: '#hx-page-container > *')`, `$this->hxTriggerClientEvent('listChanged')`, `$this->hxRedirect(...)`, `$this->hxRefresh()`, `$this->backHTMX($view, $key, $success)`.
- **Layouts & Partials**: Branch on `$isHTMXRequest` in your main layout to render only the partial inner shell on boosted/HTMX requests, and use `hx-swap-oob="true"` for out-of-band list/pagination updates.
