## Vues Natives & Gabarits (`NativeAdapter`)

- BlitzPHP utilise par défaut `BlitzPHP\View\Adapters\NativeAdapter` (fichiers `.php` dans `app/Views/` ou `modules/<Mod>/Views/`).
- **Héritage de gabarits** :
  - Vue enfant :
    ```php
    <?php $this->extend('layouts/app'); ?>
    <?php $this->section('title', 'Titre de la page'); ?>
    <?php $this->start('content'); ?>
    <!-- Contenu spécifique -->
    <?php $this->end(); // ou $this->stop() / $this->endSection() ?>
    ```
  - Layout parent :
    ```php
    <title><?= esc($this->show('title', 'App')) ?></title>
    <main><?php $this->renderView(); ?></main>
    ```
- Utilisez `$this->insert('partials/nav')` pour les partiels, `component('MonComposant::methode', [...])` pour les composants de vue et `View::share([...])` pour les variables partagées.
- **Échappez toujours les sorties** avec `esc($valeur)` et conservez les paramètres de requête lors du changement de langue avec `request()->fullUrlWithQuery(['lang' => $lang])`.
- Helpers d'assets : `css_url(...)`, `js_url(...)`, `lib_css_url(...)`, `lib_js_url(...)`, `web_url(...)`.
