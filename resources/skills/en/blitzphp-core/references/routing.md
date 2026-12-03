# BlitzPHP Routing Reference

BlitzPHP uses the `BlitzPHP\Facades\Route` facade (Laravel-like fluent syntax) backed by `BlitzPHP\Router\RouteCollection` (CodeIgniter 4-style regex placeholders and `$1`/`$2` segment forwarding).

## Route Files & Discovery

1. **`app/Config/routes.php`** — default single route file.
2. **Split route files (`app/Routes/*.php`)** — configured in `app/Config/routing.php`:
   ```php
   // app/Config/routing.php
   return [
       'route_files' => [
           APP_PATH . 'Routes' . DS . 'api.php',
           APP_PATH . 'Routes' . DS . 'web.php',
       ],
   ];
   ```
   Load API routes before catch-all web SPA routes so `/api/*` matches first.
3. **Auto-discovered module/domain routes** — `Config/routes.php` inside any registered PSR-4 namespace (`modules/<Mod>/Config/routes.php`, `domain/<Ctx>/Config/routes.php`, or vendor packages) is automatically loaded when `composer.discover = true`.

## Fluent `Route::` Facade API

```php
use BlitzPHP\Facades\Route;

// HTTP verbs
Route::get('posts', 'PostsController::index')->name('posts.index');
Route::post('posts', 'PostsController::store')->name('posts.store');
Route::put('posts/(:num)', 'PostsController::update/$1');
Route::patch('posts/(:num)', 'PostsController::update/$1');
Route::delete('posts/(:num)', 'PostsController::delete/$1');
Route::match(['get', 'post'], 'contact', 'ContactController::handle');
Route::view('about', 'pages/about');
Route::redirect('old-home', 'home', 301);

// Groups with prefix, middleware, namespace, controller, subdomain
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

// Subdomain routing
Route::subdomain('checkout')->namespace('SimplePay\Checkout\Controllers')->group(function (): void {
    Route::get('(:alphanum)', 'WidgetController::render/$1');
});

// CORS preflight catch-all
Route::options('(:any)', static fn ($params, $request, $response) => $response->withType('application/json'));
```

## Resource & Presenter Routes

- `Route::resource('photos', 'PhotosController')` — maps REST verbs (`index`, `show`, `new`, `create`, `edit`, `update`, `delete`) for `ResourceController` subclasses.
- `Route::presenter('photos', 'PhotosPresenter')` — maps HTML form verbs (`index`, `show`, `new`, `create`, `edit`, `update`, `remove`, `delete`) for `ResourcePresenter` subclasses.
- Scope with `['only' => ['index', 'show']]` or `['except' => ['delete']]`.

## Placeholders & Named URL Generation

| Placeholder | Matches |
|---|---|
| `(:num)` | Digits `[0-9]+` |
| `(:alpha)` | Alphabetic `[a-zA-Z]+` |
| `(:alphanum)` | Alphanumeric `[a-zA-Z0-9]+` |
| `(:slug)` | URL-safe slug `[a-zA-Z0-9-]+` |
| `(:any)` | Any characters `.*` (put catch-alls last!) |

```php
Route::addPlaceholder('uuid', '[0-9a-fA-F]{8}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{12}');
Route::get('invoices/(:uuid)', 'InvoicesController::show/$1')->name('invoices.show');

// Generate URLs
$url = route('invoices.show', $invoiceUuid);
$alt = url_to('InvoicesController::show', $invoiceUuid);
```

## Inspecting Routes
Run `php klinge route:list` or call Lotse's `list-routes` MCP tool to verify resolved methods, URIs, names, handlers, and middlewares.
