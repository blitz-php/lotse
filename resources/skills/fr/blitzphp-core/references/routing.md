# Référence Routage BlitzPHP

BlitzPHP combine la façade fluide **`BlitzPHP\Facades\Route`** (façon Laravel) et le moteur **`BlitzPHP\Router\RouteCollection`** (placeholders regex et capture `$1`/`$2` façon CodeIgniter 4).

## Fichiers de routes & Découverte automatique

1. **`app/Config/routes.php`** — fichier de routes par défaut.
2. **Fichiers séparés (`app/Routes/*.php`)** — configurés dans `app/Config/routing.php` :
   ```php
   // app/Config/routing.php
   return [
       'route_files' => [
           APP_PATH . 'Routes' . DS . 'api.php',
           APP_PATH . 'Routes' . DS . 'web.php',
       ],
   ];
   ```
   Chargez toujours `api.php` avant les routes catch-all `web.php` pour que `/api/*` corresponde en premier.
3. **Découverte automatique des modules/domaines** — tout fichier `Config/routes.php` dans un namespace PSR-4 enregistré (`modules/<Mod>/Config/routes.php`, `domain/<Ctx>/Config/routes.php`, ou package Composer) est chargé automatiquement quand `composer.discover = true`.

## API fluide `Route::`

```php
use BlitzPHP\Facades\Route;

// Verbes HTTP
Route::get('posts', 'PostsController::index')->name('posts.index');
Route::post('posts', 'PostsController::store')->name('posts.store');
Route::put('posts/(:num)', 'PostsController::update/$1');
Route::patch('posts/(:num)', 'PostsController::update/$1');
Route::delete('posts/(:num)', 'PostsController::delete/$1');
Route::match(['get', 'post'], 'contact', 'ContactController::handle');
Route::view('a-propos', 'pages/about');
Route::redirect('ancien-accueil', 'home', 301);

// Groupes avec prefix, middleware, namespace, controller, subdomain
Route::prefix('api/v1')
    ->middleware(['api', 'auth:tokens'])
    ->namespace('App\Controllers\Api\V1')
    ->group(function (): void {
        Route::controller('OrdersController')->group(function (): void {
            Route::get('orders', 'index')->name('api.orders.index');
            Route::post('orders', 'create')->name('api.orders.create');
            Route::get('orders/(:num)', 'show/$1')->name('api.orders.show');
        });
    });

// Sous-domaines
Route::subdomain('checkout')->namespace('SimplePay\Checkout\Controllers')->group(function (): void {
    Route::get('(:alphanum)', 'WidgetController::render/$1');
});

// Preflight CORS
Route::options('(:any)', static fn ($params, $request, $response) => $response->withType('application/json'));
```

## Routes Resource & Presenter

- `Route::resource('photos', 'PhotosController')` — génère les routes REST (`index`, `show`, `new`, `create`, `edit`, `update`, `delete`) pour `ResourceController`.
- `Route::presenter('photos', 'PhotosPresenter')` — génère les routes HTML (`index`, `show`, `new`, `create`, `edit`, `update`, `remove`, `delete`) pour `ResourcePresenter`.
- Filtrage possible via `['only' => ['index', 'show']]` ou `['except' => ['delete']]`.

## Placeholders & Génération d'URL

| Placeholder | Correspond à |
|---|---|
| `(:num)` | Chiffres `[0-9]+` |
| `(:alpha)` | Lettres `[a-zA-Z]+` |
| `(:alphanum)` | Alphanumérique `[a-zA-Z0-9]+` |
| `(:slug)` | Slug URL `[a-zA-Z0-9-]+` |
| `(:any)` | Tout caractère `.*` (à placer en dernier !) |

```php
Route::addPlaceholder('uuid', '[0-9a-fA-F]{8}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{12}');
Route::get('invoices/(:uuid)', 'InvoicesController::show/$1')->name('invoices.show');

$url = route('invoices.show', $invoiceUuid);
$alt = url_to('InvoicesController::show', $invoiceUuid);
```

## Inspection
Exécutez `php klinge route:list` ou utilisez l'outil MCP `list-routes` de Lotse.
