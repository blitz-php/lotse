---
name: blitzphp-core
description: Comprehensive BlitzPHP 1.x framework reference — architecture (standard, modular, DDD), Laravel-style Route facade over CI4 routing, controllers, PSR-15 middlewares, NativeAdapter views, array/schema config, translator localization, services, and Klinge CLI. Activates whenever building or modifying BlitzPHP apps, routes, controllers, views, configs, or Klinge commands.
version: 2.0.0
---

# BlitzPHP Core — Framework Reference

BlitzPHP (`^1.0.14-rc`, PHP `^8.2`) is a hybrid PHP framework combining **CodeIgniter 4 internals** (routing engine, `Autoloader`/`Locator`, `Services`, `Config\Registrar`, `Publisher`, `NativeAdapter` views) with **Laravel ergonomics** (`BlitzPHP\Facades\Route`, `DataValidation`, `Utilities\Resources\Resource`, Wolke ORM, Klinge CLI). It is **neither raw Laravel nor raw CodeIgniter 4** — never guess APIs from either framework without checking here.

> **Related skills**: `blitzphp-advanced` for `modules/`/`domain/` & `Registrar`, `blitzphp-api` for `RestController` & `DataValidation`, `blitzphp-database` / `blitzphp-wolke` for persistence, `blitzphp-infrastructure` for Events, Storage, Mail, Cache, Session, Logging & Exceptions, `blitzphp-security` for Encryption, Hashing, CSRF/CORS/CSP, `blitzphp-utilities` for `Arr`/`Collection`/`Date`/`Text`/Helpers, `blitzphp-testing` for Kahlan specs.

## Reference Documents

For deep dives, read the relevant reference on demand from `references/`:

| Reference | When to read |
|---|---|
| `references/routing.md` | `Route::` facade, `app/Routes/{api,web}.php`, groups, subdomains, placeholders, `resource()` |
| `references/controllers-http.md` | `BaseController`, `ApplicationController`, `ResourcePresenter`, `Request`, `Response`, redirects |
| `references/middlewares.md` | PSR-15 `MiddlewareInterface`, `BaseMiddleware` (`$fillable`), `app/Config/middlewares.php` |
| `references/views-localization.md` | `NativeAdapter`, Blade/Twig/Smarty/Latte/Plates adapters, decorators, URL helpers, `translator->setLocale()` |
| `references/services-klinge.md` | `service()`, `container()`, `config()`, path helpers, custom Klinge commands & generators |
| `references/container-facades-contracts.md` | PHP-DI `AbstractProvider`, `definitions()` vs `register()`, `aliases.php`, 22 Facades, 25 Contracts |
| `references/deployment-and-apps.md` | `ENVIRONMENT`, multi-app setup, Nginx/Apache, `php klinge optimize` & deployment checklist |
| `references/gotchas.md` | Critical pitfalls and **BlitzPHP vs Laravel vs CI4** comparison table |

---

## Directory Layout & Which Pattern for Which Job

Follow the project's existing layout (`standard`, `modular`, or `ddd`). Never create a second layout alongside an existing one or scaffold unused directories up front.

| Job | Reach for | Lives in (`standard`) | Lives in (`modular` / `ddd`) |
|---|---|---|---|
| Entrypoint & env boot | `Boot::web\|klinge\|test` | `public/index.php`, `klinge`, `boot/` | Same root |
| Route definitions | `BlitzPHP\Facades\Route` | `app/Config/routes.php` or `app/Routes/*.php` | `{modules\|domain}/<Name>/Config/routes.php` |
| Web / MVC controller | `ApplicationController` or `ResourcePresenter` | `app/Controllers/` | `<Name>/Controllers/` |
| REST API controller | `RestController` or `ResourceController` | `app/Controllers/Api/` | `<Name>/Controllers/` |
| Business logic | Service class (or invokable Action for complex ops) | `app/Services/` (or `app/Actions/`) | `<Name>/Services/` |
| Input validation | `DataValidation` subclass | `app/Validations/` | `<Name>/Validations/` |
| Query-Builder repository | `BlitzPHP\Database\Model` via `model()` | `app/Models/` | `<Name>/Models/` |
| ActiveRecord ORM | `BlitzPHP\Wolke\Entity` (`blitz-php/wolke`) | `app/Entities/` | `app/Entities/` or `<Name>/Entities/` |
| API JSON shape | `BlitzPHP\Utilities\Resources\Resource` | `app/Resources/` | `<Name>/Resources/` |
| PSR-15 middleware | `MiddlewareInterface` / `BaseMiddleware` | `app/Middlewares/` | `<Name>/Middlewares/` |
| CLI command | `BlitzPHP\Cli\Console\Command` | `app/Commands/` | `<Name>/Commands/` |
| Fixed domain values | PHP 8.2 backed `enum` | `app/Enums/` | `<Name>/Enums/` |

---

## Core Rules (With Reasons)

1. **Always include `declare(strict_types=1);` and typed signatures** — `BlitzPHP\CodingStandard\Blitz` and PHPStan level 4 enforce strict types and explicit return types (`: void`, etc.).
2. **Keep business logic in `Services/` (not controllers or views)** — controllers only validate input, delegate to services/models, and return HTTP responses.
3. **Never call models/entities from views** — pass prepared data from the controller so views stay pure presentation and testable.
4. **Always pass a default fallback to `config()` on optional reads** — `config('missing.key')` with 1 argument throws `BlitzPHP\Exceptions\ConfigException`! Always write `config('app.feature', false)`.
5. **Switch locale only via `service('translator')->setLocale($locale)`** — `$this->request->setLocale()` does **not** exist on `BlitzPHP\Http\Request`.
6. **Follow sibling files** — before creating a controller, model, validation, or view, read an existing file in the same module/domain and match its base class, docblock style, and response format.

---

## Routing Quick Reference (Laravel Facade over CI4 Engine)

BlitzPHP defines routes using the `BlitzPHP\Facades\Route` facade (or `$routes` variable), backed by `BlitzPHP\Router\RouteCollection` (CI4-style placeholders and `$1`/`$2` forwarding):

```php
<?php

declare(strict_types=1);

use BlitzPHP\Facades\Route;

Route::get('/', 'HomeController::index')->name('home');

Route::prefix('admin')->middleware(['auth:session', 'group:admin'])->namespace('App\Controllers\Admin')->group(function (): void {
    Route::get('users', 'UsersController::index')->name('admin.users.index');
    Route::get('users/(:num)', 'UsersController::show/$1')->name('admin.users.show');
    Route::post('users', 'UsersController::create')->name('admin.users.create');
    Route::resource('articles', 'ArticlesController');
});
```

- Placeholders: `(:num)`, `(:alpha)`, `(:alphanum)`, `(:slug)`, `(:any)`. Add custom ones via `Route::addPlaceholder('uuid', '[0-9a-f-]{36}')`.
- Split route files (`app/Routes/api.php`, `app/Routes/web.php`) are enabled via `app/Config/routing.php` `'route_files'`.

---

## Controllers, Validation & Views Quick Reference

```php
<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Services\PostService;
use App\Validations\StorePostValidation;
use Psr\Http\Message\ResponseInterface;

class PostsController extends ApplicationController
{
    public function index(PostService $posts): ResponseInterface
    {
        return $this->render('posts/index', [
            'posts' => $posts->paginateLatest(),
        ]);
    }

    public function store(PostService $posts): ResponseInterface
    {
        $input = $this->validate(StorePostValidation::class);
        $posts->create($input->all());

        return redirect()->route('posts.index')->with('success', __('Post created.'));
    }
}
```

### `NativeAdapter` View Inheritance (`app/Views/posts/index.php`)
```php
<?php $this->extend('layouts/app'); ?>
<?php $this->section('title', __('Posts')); ?>
<?php $this->start('content'); ?>
    <?php foreach ($posts as $post): ?>
        <article><?= esc($post->title) ?></article>
    <?php endforeach; ?>
<?php $this->end(); ?>
```
In `app/Views/layouts/app.php`, render child content via `<?php $this->renderView(); ?>` and sections via `<?= esc($this->show('title', 'BlitzPHP')) ?>`.

---

## Reach for These When the Situation Calls For It

- **Complex single-use domain workflows** (e.g., financial checkout, multi-step state transition invoked from both HTTP and Queue/Klinge): extract an invokable Action class (`App\Actions\Order\CancelOrderAction` with `__invoke()`) called by your Service or Controller.
- **Fixed status/category sets**: use PHP 8.2 backed `enum` in `app/Enums/` with domain helper methods directly on the enum.
- **Cross-layer structured payloads**: use `readonly` DTO classes when raw associative arrays become hard to track across Services.

---

## ❌ Anti-Patterns

- ❌ Calling `$this->request->setLocale(...)` (throws `BadMethodCallException` / missing method).
- ❌ Calling `config('some.optional_key')` without a 2nd `$default` argument.
- ❌ Writing Laravel Blade directives (`@foreach`, `@auth`, `@csrf`) in `NativeAdapter` `.php` views.
- ❌ Calling `whereNull()` on `blitz-php/database` Query Builder (use `->whereNull()` only if verified, or check `references/gotchas.md` and `blitzphp-database`).
- ❌ Putting CI4 `$routes->get(..., ['filter' => ...])` config classes in `app/Config/Filters.php` — BlitzPHP uses `app/Config/middlewares.php` and array configs.
- ❌ Echoing unescaped user input in views instead of `<?= esc($var) ?>`.
- ❌ Returning `redirect()->to(...)` without `return`.
