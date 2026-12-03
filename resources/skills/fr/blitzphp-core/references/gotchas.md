# Pièges critiques BlitzPHP & Tableau comparatif

## Top 10 des pièges BlitzPHP

1. **`$this->request->setLocale()` n'existe pas** — utilisez toujours `service('translator')->setLocale($locale)`.
2. **`config('cle.absente')` lève `ConfigException`** — fournissez toujours une valeur par défaut en 2e argument (`config('cle.absente', null)`).
3. **Database `Model` vs Wolke `Entity`** — `app/Models/` (`BlitzPHP\Database\Model`) sont des repositories Query Builder instanciés via `model(MonModel::class)` ; `app/Entities/` (`BlitzPHP\Wolke\Entity`) sont les entités ORM ActiveRecord. Ne mélangez jamais leurs APIs.
4. **`BaseConnection::select()` n'existe pas** — `select()` appartient au Query Builder (`db()->table('users')->select(...)`), tandis que `BaseConnection::query($sql, $bindings)` exécute du SQL brut paramétré.
5. **Séparateur des messages de validation = deux-points (`:`)** — `'email:required' => '...'`, pas `'email.required'`.
6. **Schild stocke `email` et `password_hash` dans `auth_identities`**, PAS dans `users`. Et les règles dans `app/Config/auth.php` DOIVENT être des tableaux, jamais des chaînes `|`.
7. **Trait & middleware Vollmacht** — utilisez `BlitzPHP\Vollmacht\HasApiTokens` (pas `Traits\HasApiTokens`) et le middleware `'auth:vollmacht'` (pas `'vollmacht:auth'`).
8. **`parametre('app.foo', null)` ÉCRIT `null`** — `parametre()` teste `func_num_args()`. Utilisez `service('parametres')->get('app.foo', default: 'bar')` pour lire avec repli par défaut.
9. **`service('httpclient', $url)` est partagé par défaut** — passez `$shared = false` (`service('httpclient', $url, false)`) dès que vous appelez plusieurs APIs.
10. **Les closures Kahlan ne doivent pas être `static`** — `describe()` / `it()` / `beforeEach()` lient `$this` ; `static function` casse l'exécution des tests Kahlan.

---

## BlitzPHP vs Laravel vs CodeIgniter 4

| Fonctionnalité | Laravel | CodeIgniter 4 | **BlitzPHP 1.x** |
|---|---|---|---|
| Outil CLI | `php artisan` | `php spark` | `php klinge` |
| Format de config | Tableaux `config/*.php` | Classes `app/Config/*.php` | **Tableaux `app/Config/*.php` + `Nette\Schema`** |
| Lecture config | `config('a.b', $def)` | `config('App')->prop` | `config('a.b', $def)` (1 arg lève une exception si absent) |
| API de routage | `Route::get(...)` | `$routes->get(...)` | Façade `Route::get(...)` sur `RouteCollection` |
| Paramètres de route | `{id}` | `(:num)` + `$1` | `(:num)` / `(:slug)` / `(:uuid)` + `$1` |
| Intercepteurs HTTP | Middleware | `Filters` (`app/Config/Filters.php`) | **Middlewares PSR-15** (`app/Config/middlewares.php`) |
| Données requête | `$request->input('k')` | `$this->request->getVar('k')` | `$request->input('k')` / `post()` / `query()` |
| Validation | `FormRequest` | `$this->validate([...])` | `BlitzPHP\Validation\DataValidation` (ou `$this->validate([...])`) |
| Clé message validation | `'email.required'` | `'email' => ['required' => ...]` | `'email:required'` |
| Vues | Blade (`@extends`, `@section`) | PHP natif (`$this->extend`, `$this->section`) | `NativeAdapter` (`$this->extend`, `$this->start`/`$this->end`, `$this->renderView()`) |
| Repository Query Builder | *(Eloquent uniquement)* | `CodeIgniter\Model` | `BlitzPHP\Database\Model` (`model(FooModel::class)`) |
| ORM ActiveRecord | Eloquent (`App\Models`) | *(Entity DTO simple)* | **Wolke** (`BlitzPHP\Wolke\Entity` dans `app/Entities/`) |
| Auth | Breeze / Sanctum | CI4 Shield | **Schild** (`blitz-php/schild` : `auth()`, `auth:session`, `auth:tokens`) |
| Serveur OAuth2 | Laravel Passport | *(aucun)* | **Vollmacht** (`blitz-php/vollmacht` : `HasApiTokens`, `'auth:vollmacht'`) |
| Paramètres | *(package tiers)* | CI4 Settings (`setting()`) | **Parametres** (`parametre('fichier.cle')`) |
| Tests | Pest / PHPUnit (`tests/`) | PHPUnit (`tests/`) | **Kahlan** (`spec/*.spec.php`, `kahlan-config.php`) |
