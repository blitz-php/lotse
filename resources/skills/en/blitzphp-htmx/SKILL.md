---
name: blitzphp-htmx
description: Server-rendered reactive UIs in BlitzPHP via dimtrovich/blitzphp-htmx — Htmx middleware ($isHTMXRequest, $isHTMXBoosted), Controller trait (hxFlash, hxLocation, hxTriggerClientEvent, hxRedirect, backHTMX), boosted navigation, modals, and hx-swap-oob partial updates. Activates on mentions of "HTMX", "isHtmx", "hxFlash", "hxLocation", "hx-swap-oob", "$isHTMXRequest", or "blitzphp-htmx".
version: 2.0.0
---

# BlitzPHP + HTMX (`dimtrovich/blitzphp-htmx`) — Reference

`dimtrovich/blitzphp-htmx` turns BlitzPHP's `NativeAdapter` views into a reactive, SPA-like interface without a heavy JS framework by wrapping BlitzPHP's `Request`, `Response`, and `Redirection` classes cleanly.

> **Related skills**: `blitzphp-core` for `NativeAdapter` views & middlewares, `blitzphp-vite-vue` for Glide image helpers often paired with SSR sites.

## Reference Documents

| Reference | When to read |
|---|---|
| `references/layouts-modals-oob.md` | Layout switching (`$isHTMXRequest`), `hx-boost`, `hx-swap-oob` partial refreshes, modals, `hxFlash` client glue |

---

## Core Rules (With Reasons)

1. **Apply `Dimtrovich\BlitzPHP\Htmx\Middlewares\Htmx` to your HTMX route group** (e.g., `admin` or `web` in `app/Config/middlewares.php` alongside `ShareErrorsFromSession`) — injects `$isHTMXRequest` and `$isHTMXBoosted` into every view and tags request attributes.
2. **Use `Dimtrovich\BlitzPHP\Htmx\Traits\Controller` in your base web/admin controller** — adds `$this->isHtmx()`, `$this->isBoosted()`, `$this->hxFlash()`, `$this->hxLocation()`, `$this->hxTriggerClientEvent()`, `$this->backHTMX()`.
3. **Branch on `$isHTMXRequest` in your master layout** — return only the inner `#hx-page-container` shell on HTMX requests instead of sending duplicate `<html>/<head>` markup.
4. **Return HTTP `204` with `hxTriggerClientEvent()` + `hxFlash()` on modal/delete mutations** — lets the client JS close the modal and trigger targeted `hx-get` list refreshes cleanly without reloading the page.

---

## Quick Reference

### Middleware (`app/Config/middlewares.php`)
```php
'groups' => [
    'admin' => [
        \BlitzPHP\Middlewares\ShareErrorsFromSession::class,
        \Dimtrovich\BlitzPHP\Htmx\Middlewares\Htmx::class,
    ],
],
```

### Controller Usage
```php
<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use BlitzPHP\Controllers\ApplicationController;
use Dimtrovich\BlitzPHP\Htmx\Traits\Controller as HtmxController;
use Psr\Http\Message\ResponseInterface;

abstract class BaseAdminController extends ApplicationController
{
    use HtmxController;
}
```

```php
// Inspecting HTMX request
if ($this->isHtmx()) {
    $target  = $this->hxTarget();
    $trigger = $this->hxTrigger();
}

// Redirecting / swapping via HTMX headers
return $this->hxLocation(
    path: route('admin.products.index'),
    event: 'listChanged',
    target: '#hx-page-container',
    select: '#hx-page-container > *',
);

// Silent 204 success for modal save / row delete
return $this->hxTriggerClientEvent('listChanged')
    ->hxFlash(__('Product saved successfully.'), 'success')
    ->withStatus(204);
```

---

## ❌ Anti-Patterns

- ❌ Returning a full `<html>` document when `$isHTMXRequest` is `true` without `#hx-page-container` selection.
- ❌ Relying on `$this->request->isHtmx()` without wrapping or using `Traits\Controller` (base `BlitzPHP\Http\Request` relies on `$request->is('htmx')` or `Htmx\Traits\Controller`).
- ❌ Expecting `hxTriggeringEvent()` to read `HX-Triggering-Event` — `blitzphp-htmx` checks header `'Triggering-Event'`.
- ❌ Returning `redirect()->back()` on HTMX validation failures when a modal form expects the re-rendered partial with `->withErrors($errors)`.
