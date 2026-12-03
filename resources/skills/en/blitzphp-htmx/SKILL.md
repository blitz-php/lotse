---
name: blitzphp-htmx
description: Build server-rendered interactive UIs in BlitzPHP using dimtrovich/blitzphp-htmx (Htmx middleware, Controller trait, hxLocation, hxFlash, hx-swap-oob partials).
---

# BlitzPHP + HTMX (`dimtrovich/blitzphp-htmx`)

## Middleware & Controller Setup
- Register `Dimtrovich\BlitzPHP\Htmx\Middlewares\Htmx` in `app/Config/middlewares.php` (e.g. inside the `web` or `admin` group alongside `ShareErrorsFromSession`).
  - It shares `$isHTMXRequest` and `$isHTMXBoosted` with all views and attaches `htmx`, `htmx-boosted`, `htmx-trigger` attributes to the request.
- Use `Dimtrovich\BlitzPHP\Htmx\Traits\Controller` in your base web/admin controller.

## Controller Helpers
- Inspection: `$this->isHtmx()`, `$this->isBoosted()`, `$this->hxTarget()`, `$this->hxTrigger()`, `$this->hxTriggerName()`.
- Response & Navigation:
  - `$this->hxFlash('Saved successfully', 'success')` (sets custom `BHX-Flash` JSON header)
  - `$this->hxLocation(path: route('admin.users'), event: 'listChanged', target: '#hx-page-container', select: '#hx-page-container > *')`
  - `$this->hxTriggerClientEvent('listChanged')->hxFlash('Deleted', 'success')->withStatus(204)`
  - `$this->hxRedirect($url)`, `$this->hxRefresh()`, `$this->hxRetarget('#modal')`, `$this->hxReswap('innerHTML')`
  - `$this->backHTMX($view, $key, $success)`

## Layout & Partial Conventions
- Branch in the main layout (`app/Views/layouts/admin.php`):
  ```php
  <?php if ($isHTMXRequest): ?>
      <?= $this->insert('partials/admin.body') ?>
  <?php else: ?>
      <!-- Full HTML shell wrapping #hx-page-container -->
  <?php endif; ?>
  ```
- Use `hx-boost="true" hx-target="#hx-page-container" hx-select="#hx-page-container > *"` for SPA-like navigation.
- Use `hx-swap-oob="true"` on `#hx-list` and `#hx-pagination` partials to refresh dynamic tables after modal/form mutations.
