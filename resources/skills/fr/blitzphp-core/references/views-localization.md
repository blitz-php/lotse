# Référence Vues (`NativeAdapter`) & Localisation

BlitzPHP utilise par défaut `BlitzPHP\View\Adapters\NativeAdapter` (templates `.php` dans `app/Views/` ou `modules/<Mod>/Views/`).

## Héritage de gabarits, Sections & Partiels

### Vue enfant (`app/Views/orders/show.php`)
```php
<?php $this->extend('layouts/app'); // ou '\MonModule\Views\layouts\app' ?>

<?php $this->section('title', __('Commande #:id', ['id' => $order->id])); ?>

<?php $this->start('content'); ?>
<section class="order-detail">
    <h1><?= esc($order->reference) ?></h1>
    <?= $this->insert('orders/partials/items', ['items' => $order->items]) ?>
</section>
<?php $this->end(); // alias : $this->stop(), $this->endSection() ?>
```

### Layout parent (`app/Views/layouts/app.php`)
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

## Règles & Pièges des vues

- **N'imbriquez jamais `$this->section()` / `$this->start()`** — fermez toujours chaque section avec `$this->end()` avant d'en ouvrir une autre.
- **Ne faites jamais de `return;` anticipé** dans une vue enfant utilisant `$this->extend()`.
- **Variables globales** : `BlitzPHP\Facades\View::share(['currentUser' => $user])`.
- **Composants** : `<?= component('Alert::render', ['type' => 'info', 'message' => __('Enregistré')]) ?>`.
- **Échappement** : utilisez toujours `esc($valeur)` (`'html'`, `'js'`, `'attr'`, `'url'`, `'css'`).
- **Liens de changement de langue** : préservez les paramètres d'URL :
  ```php
  <a href="<?= request()->fullUrlWithQuery(['lang' => 'en']) ?>">EN</a>
  ```

## Localisation (`service('translator')`)

- **CRITIQUE** : N'appelez **jamais** `$this->request->setLocale($locale)`. Cette méthode n'existe pas.
- Utilisez toujours :
  ```php
  service('translator')->setLocale($locale);
  ```
- Placez vos dictionnaires dans `app/Translations/<locale>/App.php` et traduisez via `__('cle')` ou `__('Texte littéral')`.
