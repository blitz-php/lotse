# HTMX Layouts, Modals & `hx-swap-oob` Patterns

## Layout Switching (`app/Views/layouts/admin.php`)

```php
<?php if ($isHTMXRequest): ?>
    <?= $this->insert('partials/admin.body') ?>
<?php else: ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title><?= esc($this->show('title', 'Admin')) ?></title>
</head>
<body hx-ext="loading-states">
    <?= $this->insert('partials/sidebar') ?>
    <?= $this->insert('partials/admin.body') ?>
    <script src="<?= js_url('htmx') ?>"></script>
</body>
</html>
<?php endif; ?>
```

Where `app/Views/partials/admin.body.php` wraps the dynamic container:
```php
<main id="hx-page-container">
    <?php $this->renderView(); ?>
</main>
```

## Boosted Navigation
```html
<a href="<?= route('admin.orders.index') ?>"
   hx-boost="true"
   hx-target="#hx-page-container"
   hx-select="#hx-page-container > *">Orders</a>
```

## Dynamic List + Out-of-Band (`hx-swap-oob`) Refresh
In the main page view:
```html
<div id="hx-list"
     hx-get="<?= route('admin.orders.index') ?>?action=get-list"
     hx-trigger="load, listChanged from:body">
</div>
<div id="hx-pagination"></div>
```

In the controller when `action=get-list`:
```php
if ($this->request->query('action') === 'get-list') {
    return $this->render('admin/orders/htmx/list', ['orders' => $orders]);
}
```

In `admin/orders/htmx/list.php`:
```php
<div id="hx-list" hx-swap-oob="true">
    <!-- Rendered table rows -->
</div>
<div id="hx-pagination" hx-swap-oob="true">
    <!-- Rendered pagination links -->
</div>
```

## Validation Errors in Modal Forms
On validation failure inside an HTMX form submission, re-render the form partial directly instead of redirecting:
```php
return $this->backHTMX('admin/orders/htmx/form', $validator->errors(), success: false);
```
And on client JS (`htmx:afterOnLoad`), listen for status `204` + custom `BHX-Flash` JSON header (set by `$this->hxFlash(...)`) to close the modal and show a toast notification.
