## Intégration HTMX (`dimtrovich/blitzphp-htmx`)

- **Middleware** : appliquez `Dimtrovich\BlitzPHP\Htmx\Middlewares\Htmx` sur le groupe de routes web/admin. Il partage `$isHTMXRequest` et `$isHTMXBoosted` dans toutes les vues.
- **Trait Contrôleur** : utilisez `Dimtrovich\BlitzPHP\Htmx\Traits\Controller` dans votre contrôleur de base :
  - Inspection : `$this->isHtmx()`, `$this->isBoosted()`, `$this->hxTarget()`, `$this->hxTrigger()`.
  - En-têtes de réponse : `$this->hxFlash('Enregistré', 'success')`, `$this->hxLocation(path: ..., target: '#hx-page-container', select: '#hx-page-container > *')`, `$this->hxTriggerClientEvent('listChanged')`, `$this->hxRedirect(...)`, `$this->hxRefresh()`, `$this->backHTMX($view, $key, $success)`.
- **Layouts & Partiels** : testez `$isHTMXRequest` dans le layout pour ne rendre que la coquille partielle, et utilisez `hx-swap-oob="true"` pour rafraîchir listes et paginations.
