# Layouts HTMX, Modales & Partiels `hx-swap-oob`

## Bascule de layout (`app/Views/layouts/admin.php`)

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

Où `app/Views/partials/admin.body.php` encapsule le conteneur dynamique :
```php
<main id="hx-page-container">
    <?php $this->renderView(); ?>
</main>
```

## Navigation boostée
```html
<a href="<?= route('admin.orders.index') ?>"
   hx-boost="true"
   hx-target="#hx-page-container"
   hx-select="#hx-page-container > *">Commandes</a>
```

## Liste dynamique + Rafraîchissement Out-of-Band (`hx-swap-oob`)
Dans la vue principale :
```html
<div id="hx-list"
     hx-get="<?= route('admin.orders.index') ?>?action=get-list"
     hx-trigger="load, listChanged from:body">
</div>
<div id="hx-pagination"></div>
```

Dans le contrôleur lorsque `action=get-list` :
```php
if ($this->request->query('action') === 'get-list') {
    return $this->render('admin/orders/htmx/list', ['orders' => $orders]);
}
```

Dans `admin/orders/htmx/list.php` :
```php
<div id="hx-list" hx-swap-oob="true">
    <!-- Lignes du tableau -->
</div>
<div id="hx-pagination" hx-swap-oob="true">
    <!-- Liens de pagination -->
</div>
```

## Erreurs de validation dans les modales
En cas d'échec de validation lors d'une soumission HTMX, re-rendez le partiel directement :
```php
return $this->backHTMX('admin/orders/htmx/form', $validator->errors(), success: false);
```
Côté JS (`htmx:afterOnLoad`), écoutez le statut `204` + l'en-tête JSON personnalisé `BHX-Flash` (émis par `$this->hxFlash(...)`) pour fermer la modale et afficher une notification.
