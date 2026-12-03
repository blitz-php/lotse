# Views (`NativeAdapter`) & Localization Reference

BlitzPHP defaults to `BlitzPHP\View\Adapters\NativeAdapter` (`.php` templates in `app/Views/` or `modules/<Mod>/Views/`).

## Layout Inheritance, Sections & Partials

### Child View (`app/Views/orders/show.php`)
```php
<?php $this->extend('layouts/app'); // or '\MyModule\Views\layouts\app' ?>

<?php $this->section('title', __('Order #:id', ['id' => $order->id])); ?>

<?php $this->start('content'); ?>
<section class="order-detail">
    <h1><?= esc($order->reference) ?></h1>
    <?= $this->insert('orders/partials/items', ['items' => $order->items]) ?>
</section>
<?php $this->end(); // aliases: $this->stop(), $this->endSection() ?>
```

### Parent Layout (`app/Views/layouts/app.php`)
```php
<!DOCTYPE html>
<html lang="<?= esc(service('translator')->getLocale()) ?>">
<head>
    <meta charset="utf-8">
    <title><?= esc($this->show('title', config('app.name', 'BlitzPHP'))) ?></title>
    <link rel="stylesheet" href="<?= css_url('app') ?>">
    <?= $this->stylesBundle() ?>
</head>
<body>
    <main><?php $this->renderView(); ?></main>
    <script src="<?= js_url('app') ?>"></script>
    <?= $this->scriptsBundle() ?>
</body>
</html>
```

## View Rules & Gotchas

- **Never nest `$this->section()` / `$this->start()` calls** — close each section with `$this->end()` before opening another.
- **Never `return;` early inside a child view** that calls `$this->extend()` — layout assembly expects the whole template to finish.
- **Sharing globals**: `BlitzPHP\Facades\View::share(['currentUser' => $user])` makes variables available to every rendered template.
- **Components**: `<?= component('Alert::render', ['type' => 'info', 'message' => __('Saved')]) ?>`.
- **Escaping**: always wrap untrusted output with `esc($value)` (HTML) or `esc($value, 'js'|'attr'|'url'|'css')`.
- **Language switch links**: preserve existing query parameters (tokens, theme, page):
  ```php
  <a href="<?= request()->fullUrlWithQuery(['lang' => 'fr']) ?>">FR</a>
  ```

## Localization (`service('translator')`)

- **CRITICAL**: Never call `$this->request->setLocale($locale)`. `Request` has no `setLocale()` method.
- Always change locale via:
  ```php
  service('translator')->setLocale($locale);
  ```
- Place dictionaries in `app/Translations/<locale>/App.php` (e.g. `app/Translations/fr/App.php` returning key/translation pairs) and translate via `__('key')` or `__('Literal string')`.
