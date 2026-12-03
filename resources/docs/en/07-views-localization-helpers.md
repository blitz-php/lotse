# Views, Localization & Helpers

## `NativeAdapter` Templates
Views are plain PHP files under `app/Views/` or `modules/<Module>/Views/`:
- Inherit a layout: `$this->extend('layouts/app')`
- Define sections: `$this->section('title', 'Home')` or `$this->start('content') ... $this->end()`
- Render child view inside layout: `$this->renderView()`
- Include partials: `$this->insert('partials/sidebar')`
- Render reusable components: `component('Alert::render', ['type' => 'success'])`
- Escape output: `<?= esc($userInput) ?>`

## Localization (`service('translator')`)
- **NEVER** call `$this->request->setLocale($lang)` (method does not exist!).
- Always call `service('translator')->setLocale($lang)`.
- Translate strings with `__('message.key')` or `__('Raw text')` using `app/Translations/<locale>/App.php`.
- Preserve query params on language switch URLs: `request()->fullUrlWithQuery(['lang' => 'en'])`.

## Asset & URL Helpers
- `css_url('app')`, `js_url('app')`, `lib_css_url(...)`, `lib_js_url(...)`, `web_url('img/logo.png')`
- `route('users.show', $id)`, `url_to('users.show', $id)`
