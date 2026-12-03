# Routing, Controllers & HTTP

## Defining Routes (`BlitzPHP\Facades\Route`)
Routes are defined in `app/Config/routes.php`, split files `app/Routes/api.php` & `app/Routes/web.php` (configured in `app/Config/routing.php` `'route_files'`), or module `Config/routes.php`.

```php
use BlitzPHP\Facades\Route;

Route::prefix('api/v1')->middleware('api')->namespace('App\Controllers\Api')->group(function (): void {
    Route::get('users', 'UsersController::index')->name('users.index');
    Route::get('users/(:num)', 'UsersController::show/$1')->name('users.show');
    Route::post('users', 'UsersController::create');
    Route::resource('posts', 'PostsController');
});
```

Built-in placeholders: `(:num)`, `(:alpha)`, `(:alphanum)`, `(:slug)`, `(:any)`. Register custom ones with `Route::addPlaceholder('uuid', '[0-9a-f-]+')`.

## Base Controllers
- `BlitzPHP\Controllers\BaseController`: provides `$request`, `$response`, `$logger`, `validate()`, `validateData()`, `validation()`.
- `BlitzPHP\Controllers\ApplicationController`: MVC views (`$this->view()`, `$this->render()`, `$this->addData()`, `$this->layout`).
- `BlitzPHP\Controllers\RestController` & `ResourceController`: RESTful JSON API controllers with `initialize()`, `handleException()`, `respondSuccess()`, `respondCreated()`, `respondUpdated()`, `respondDeleted()`, `respondBadRequest()`, `respondUnauthorized()`, `respondForbidden()`, `respondNotFound()`, `respondConflict()`.
- `BlitzPHP\Controllers\ResourcePresenter`: HTML CRUD resource controller (`index`, `show`, `new`, `create`, `edit`, `update`, `remove`, `delete`).

## Request & Response
- `Request`: `all()`, `input()`, `query()`, `post()`, `cookie()`, `file()`, `hasFile()`, `header()`, `hasHeader()`, `bearerToken()`, `method()`, `path()`, `url()`, `fullUrlWithQuery()`, `is('ajax'|'ssl')`.
- `Response`: `json()`, `xml()`, `view()`, `download()`, `stream()`, `redirect()`, `withLocation()`, `noCache()`.
