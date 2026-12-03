## Native Views & Templates (`NativeAdapter`)

- BlitzPHP defaults to `BlitzPHP\View\Adapters\NativeAdapter` (`.php` templates in `app/Views/` or `modules/<Mod>/Views/`).
- **Layout inheritance**:
  - Child view:
    ```php
    <?php $this->extend('layouts/app'); ?>
    <?php $this->section('title', 'Page Title'); ?>
    <?php $this->start('content'); ?>
    <!-- Page content -->
    <?php $this->end(); // or $this->stop() / $this->endSection() ?>
    ```
  - Parent layout:
    ```php
    <title><?= esc($this->show('title', 'App')) ?></title>
    <main><?php $this->renderView(); ?></main>
    ```
- Use `$this->insert('partials/nav')` for partials, `component('MyComponent::method', [...])` for view components, and `View::share([...])` for global view data.
- **Always escape dynamic output** with `esc($value)` and preserve query params on language switch links via `request()->fullUrlWithQuery(['lang' => $lang])`.
- Asset helpers: `css_url(...)`, `js_url(...)`, `lib_css_url(...)`, `lib_js_url(...)`, `web_url(...)`.
