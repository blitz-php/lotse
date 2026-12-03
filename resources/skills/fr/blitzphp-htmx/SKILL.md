---
name: blitzphp-htmx
description: Interfaces SSR réactives avec dimtrovich/blitzphp-htmx — middleware Htmx ($isHTMXRequest, $isHTMXBoosted), trait Controller (hxFlash, hxLocation, hxTriggerClientEvent, hxRedirect, backHTMX), navigation boostée, modales et mises à jour partielles hx-swap-oob. S'active sur "HTMX", "isHtmx", "hxFlash", "hxLocation", "hx-swap-oob", "$isHTMXRequest" ou "blitzphp-htmx".
version: 2.0.0
---

# BlitzPHP + HTMX (`dimtrovich/blitzphp-htmx`) — Référence

`dimtrovich/blitzphp-htmx` transforme les vues `NativeAdapter` de BlitzPHP en interface réactive façon SPA sans framework JS lourd, en enveloppant proprement `Request`, `Response` et `Redirection`.

> **Skills associés** : `blitzphp-core` pour les vues `NativeAdapter` & middlewares, `blitzphp-vite-vue` pour le helper d'images Glide souvent combiné aux sites SSR.

## Documents de référence

| Référence | Quand la lire |
|---|---|
| `references/layouts-modals-oob.md` | Bascule de layout (`$isHTMXRequest`), `hx-boost`, `hx-swap-oob`, modales & `BHX-Flash` |

---

## Règles essentielles (avec justification)

1. **Appliquez `Dimtrovich\BlitzPHP\Htmx\Middlewares\Htmx` sur votre groupe de routes** (ex. `admin` ou `web` dans `app/Config/middlewares.php` avec `ShareErrorsFromSession`) — partage `$isHTMXRequest` et `$isHTMXBoosted` dans toutes les vues.
2. **Utilisez `Dimtrovich\BlitzPHP\Htmx\Traits\Controller` dans votre contrôleur de base web/admin** — ajoute `$this->isHtmx()`, `$this->isBoosted()`, `$this->hxFlash()`, `$this->hxLocation()`, `$this->hxTriggerClientEvent()`, `$this->backHTMX()`.
3. **Testez `$isHTMXRequest` dans le layout principal** — ne renvoyez que la coquille interne `#hx-page-container` lors des requêtes HTMX au lieu de dupliquer `<html>/<head>`.
4. **Retournez un statut `204` avec `hxTriggerClientEvent()` + `hxFlash()` lors des validations de modales / suppressions** — ferme la modale côté client et déclenche un rechargement ciblé via `hx-get`.

---

## Aide-mémoire rapide

### Middleware (`app/Config/middlewares.php`)
```php
'groups' => [
    'admin' => [
        \BlitzPHP\Middlewares\ShareErrorsFromSession::class,
        \Dimtrovich\BlitzPHP\Htmx\Middlewares\Htmx::class,
    ],
],
```

### Utilisation dans les contrôleurs
```php
<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use BlitzPHP\Controllers\ApplicationController;
use Dimtrovich\BlitzPHP\Htmx\Traits\Controller as HtmxController;

abstract class BaseAdminController extends ApplicationController
{
    use HtmxController;
}
```

```php
// Inspecter la requête HTMX
if ($this->isHtmx()) {
    $target  = $this->hxTarget();
    $trigger = $this->hxTrigger();
}

// Navigation partielle via en-tête HX-Location
return $this->hxLocation(
    path: route('admin.products.index'),
    event: 'listChanged',
    target: '#hx-page-container',
    select: '#hx-page-container > *',
);

// Succès 204 silencieux pour fermeture de modale / suppression
return $this->hxTriggerClientEvent('listChanged')
    ->hxFlash(__('Produit enregistré avec succès.'), 'success')
    ->withStatus(204);
```

---

## ❌ Anti-patterns

- ❌ Renvoyer une page HTML complète (`<html>...`) quand `$isHTMXRequest` est `true` sans sélecteur `#hx-page-container`.
- ❌ Appeler `$this->request->isHtmx()` sur la requête de base sans utiliser `Traits\Controller` (la requête BlitzPHP de base utilise `$request->is('htmx')`).
- ❌ Attendre que `hxTriggeringEvent()` lise `HX-Triggering-Event` — `blitzphp-htmx` lit l'en-tête `'Triggering-Event'`.
- ❌ Faire `redirect()->back()` sur erreur de validation dans une modale HTMX alors que celle-ci attend le partiel de formulaire ré-affiché avec `->withErrors(...)`.
