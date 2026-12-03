---
name: blitzphp-htmx
description: Construire des interfaces SSR interactives avec dimtrovich/blitzphp-htmx (middleware Htmx, trait Controller, hxLocation, hxFlash, partiels hx-swap-oob).
---

# BlitzPHP + HTMX (`dimtrovich/blitzphp-htmx`)

## Middleware & Trait Contrôleur
- Ajoutez `Dimtrovich\BlitzPHP\Htmx\Middlewares\Htmx` dans `app/Config/middlewares.php` (avec `ShareErrorsFromSession`).
  - Partage `$isHTMXRequest` et `$isHTMXBoosted` dans toutes les vues et ajoute les attributs `htmx`, `htmx-boosted`, `htmx-trigger` sur la requête.
- Utilisez `Dimtrovich\BlitzPHP\Htmx\Traits\Controller` dans votre contrôleur de base.

## Helpers de contrôleur
- Inspection : `$this->isHtmx()`, `$this->isBoosted()`, `$this->hxTarget()`, `$this->hxTrigger()`.
- Réponses :
  - `$this->hxFlash('Enregistré avec succès', 'success')` (en-tête `BHX-Flash`)
  - `$this->hxLocation(path: route('admin.users'), event: 'listChanged', target: '#hx-page-container', select: '#hx-page-container > *')`
  - `$this->hxTriggerClientEvent('listChanged')->hxFlash('Supprimé', 'success')->withStatus(204)`
  - `$this->hxRedirect($url)`, `$this->hxRefresh()`, `$this->backHTMX($view, $key, $success)`.

## Layouts & Partiels
- Dans le layout (`app/Views/layouts/admin.php`) : testez `$isHTMXRequest` pour ne rendre que la coquille partielle `#hx-page-container`.
- Utilisez `hx-boost="true" hx-target="#hx-page-container" hx-select="#hx-page-container > *"` et `hx-swap-oob="true"` sur les partiels `#hx-list` / `#hx-pagination`.
