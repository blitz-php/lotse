# BlitzPHP Critical Gotchas & Framework Comparison

## Top 10 BlitzPHP Pitfalls

1. **`$this->request->setLocale()` does not exist** — always use `service('translator')->setLocale($locale)`.
2. **`config('missing.key')` throws `ConfigException`** — always pass a default value as the 2nd argument (`config('missing.key', null)`).
3. **Database `Model` vs Wolke `Entity`** — `app/Models/` (`BlitzPHP\Database\Model`) are Query-Builder repositories instantiated with `model(MyModel::class)`; `app/Entities/` (`BlitzPHP\Wolke\Entity`) are ActiveRecord ORM classes. Never mix their APIs.
4. **`BaseConnection::select()` does not exist** — `select()` belongs to the Query Builder (`db()->table('users')->select(...)`), while `BaseConnection::query($sql, $bindings)` executes raw SQL.
5. **Custom validation message separator is a colon (`:`)** — `'email:required' => '...'`, not `'email.required'`.
6. **Schild stores `email` and `password_hash` in `auth_identities`**, NOT in `users`. And validation rules in `app/Config/auth.php` MUST be arrays, not pipe strings.
7. **Vollmacht trait & middleware** — use `BlitzPHP\Vollmacht\HasApiTokens` (not `Traits\HasApiTokens`) and middleware `'auth:vollmacht'` (not `'vollmacht:auth'`).
8. **`parametre('app.foo', null)` WRITES `null`** — `parametre()` checks `func_num_args()`. Use `service('parametres')->get('app.foo', default: 'bar')` for safe fallback reads.
9. **`service('httpclient', $url)` is shared by default** — pass `$shared = false` (`service('httpclient', $url, false)`) whenever calling multiple external APIs.
10. **Kahlan closures cannot be `static`** — `describe()` / `it()` / `beforeEach()` bind `$this`; marking them `static function` breaks Kahlan test execution.

---

## BlitzPHP vs Laravel vs CodeIgniter 4

| Feature | Laravel | CodeIgniter 4 | **BlitzPHP 1.x** |
|---|---|---|---|
| CLI tool | `php artisan` | `php spark` | `php klinge` |
| Config format | `config/*.php` arrays | `app/Config/*.php` classes | `app/Config/*.php` **arrays + `Nette\Schema`** |
| Config read | `config('a.b', $def)` | `config('App')->prop` | `config('a.b', $def)` (1 arg throws if missing!) |
| Routing API | `Route::get(...)` | `$routes->get(...)` | `Route::get(...)` facade over `RouteCollection` |
| Route params | `{id}` | `(:num)` + `$1` | `(:num)` / `(:slug)` / `(:uuid)` + `$1` |
| HTTP interceptors | PSR/Laravel Middleware | `Filters` (`app/Config/Filters.php`) | **PSR-15 Middlewares** (`app/Config/middlewares.php`) |
| Request input | `$request->input('k')` | `$this->request->getVar('k')` | `$request->input('k')` / `post()` / `query()` |
| Form validation | `FormRequest` | `$this->validate([...])` | `BlitzPHP\Validation\DataValidation` (or `$this->validate([...])`) |
| Validation msg key | `'email.required'` | `'email' => ['required' => ...]` | `'email:required'` |
| Views | Blade (`@extends`, `@section`) | Native PHP (`$this->extend`, `$this->section`) | `NativeAdapter` (`$this->extend`, `$this->start`/`$this->end`, `$this->renderView()`) |
| Query Builder repo | *(Eloquent only)* | `CodeIgniter\Model` | `BlitzPHP\Database\Model` (`model(FooModel::class)`) |
| ActiveRecord ORM | Eloquent (`App\Models`) | *(Entity DTO only)* | **Wolke** (`BlitzPHP\Wolke\Entity` in `app/Entities/`) |
| Auth | Breeze / Sanctum | CI4 Shield | **Schild** (`blitz-php/schild`: `auth()`, `auth:session`, `auth:tokens`) |
| OAuth2 server | Laravel Passport | *(none)* | **Vollmacht** (`blitz-php/vollmacht`: `HasApiTokens`, `'auth:vollmacht'`) |
| Settings storage | *(third-party)* | CI4 Settings (`setting()`) | **Parametres** (`parametre('file.key')`) |
| Test runner | Pest / PHPUnit (`tests/`) | PHPUnit (`tests/`) | **Kahlan** (`spec/*.spec.php`, `kahlan-config.php`) |
