# Vues, Localisation & Helpers

## Gabarits `NativeAdapter`
Les vues sont des fichiers PHP dans `app/Views/` ou `modules/<Module>/Views/` :
- Hériter d'un layout : `$this->extend('layouts/app')`
- Définir des sections : `$this->section('title', 'Accueil')` ou `$this->start('content') ... $this->end()`
- Rendre la vue enfant dans le layout : `$this->renderView()`
- Inclure un partiel : `$this->insert('partials/sidebar')`
- Composant réutilisable : `component('Alert::render', ['type' => 'success'])`
- Échapper les sorties : `<?= esc($userInput) ?>`

## Localisation (`service('translator')`)
- **NE JAMAIS** appeler `$this->request->setLocale($lang)` (méthode inexistante !).
- Utilisez toujours `service('translator')->setLocale($lang)`.
- Traduisez via `__('message.cle')` ou `__('Texte')` avec `app/Translations/<locale>/App.php`.
- Conservez les paramètres de requête lors d'un switch de langue : `request()->fullUrlWithQuery(['lang' => 'fr'])`.

## Helpers d'assets & URLs
- `css_url('app')`, `js_url('app')`, `lib_css_url(...)`, `lib_js_url(...)`, `web_url('img/logo.png')`
- `route('users.show', $id)`, `url_to('users.show', $id)`
