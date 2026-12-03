# Routage, Contrôleurs & HTTP

## Définition des routes (`BlitzPHP\Facades\Route`)
Les routes sont définies dans `app/Config/routes.php`, dans des fichiers dédiés `app/Routes/api.php` & `app/Routes/web.php` (via `app/Config/routing.php` `'route_files'`), ou dans `Config/routes.php` d'un module.

```php
use BlitzPHP\Facades\Route;

Route::prefix('api/v1')->middleware('api')->namespace('App\Controllers\Api')->group(function (): void {
    Route::get('users', 'UsersController::index')->name('users.index');
    Route::get('users/(:num)', 'UsersController::show/$1')->name('users.show');
    Route::post('users', 'UsersController::create');
    Route::resource('posts', 'PostsController');
});
```

Placeholders intégrés : `(:num)`, `(:alpha)`, `(:alphanum)`, `(:slug)`, `(:any)`. Placeholders personnalisés via `Route::addPlaceholder('uuid', '[0-9a-f-]+')`.

## Contrôleurs de base
- `BlitzPHP\Controllers\BaseController` : fournit `$request`, `$response`, `$logger`, `validate()`, `validateData()`, `validation()`.
- `BlitzPHP\Controllers\ApplicationController` : vues MVC (`$this->view()`, `$this->render()`, `$this->addData()`, `$this->layout`).
- `BlitzPHP\Controllers\RestController` & `ResourceController` : contrôleurs API REST avec `initialize()`, `handleException()`, `respondSuccess()`, `respondCreated()`, `respondUpdated()`, `respondDeleted()`, `respondBadRequest()`, `respondUnauthorized()`, `respondForbidden()`, `respondNotFound()`, `respondConflict()`.
- `BlitzPHP\Controllers\ResourcePresenter` : contrôleur CRUD HTML (`index`, `show`, `new`, `create`, `edit`, `update`, `remove`, `delete`).

## Requête & Réponse
- `Request` : `all()`, `input()`, `query()`, `post()`, `cookie()`, `file()`, `hasFile()`, `header()`, `hasHeader()`, `bearerToken()`, `method()`, `path()`, `url()`, `fullUrlWithQuery()`, `is('ajax'|'ssl')`.
- `Response` : `json()`, `xml()`, `view()`, `download()`, `stream()`, `redirect()`, `withLocation()`, `noCache()`.
