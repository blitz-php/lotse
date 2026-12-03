## BlitzPHP Core Architecture & Helpers

### Project Layouts
BlitzPHP projects use one of three directory layouts (never invent a different root layout unless instructed):
1. **Standard (`app/`)**: `app/{Commands,Config,Controllers,Database/{Migrations,Seeds},Entities,Helpers,Listeners,Middlewares,Models,Services,Translations,Views}`, `boot/`, `public/`, `storage/`, `spec/`, `klinge`.
2. **Modular (`modules/<ModuleName>/`)**: each module holds `Config/routes.php`, `Controllers/`, `Models/`, `Entities/`, `Validations/`, `Resources/`, `Services/`, `Views/`, auto-registered in `app/Config/autoload.php`.
3. **DDD (`domain/<BoundedContext>/`)**: bounded contexts live under `domain/<Context>/` (`Config/routes.php`, `Controllers/`, `Models/`, `Resources/`, `Validations/`, `Services/`), while shared entities live in `app/Entities/`.

### Bootstrap & Configuration
- `public/index.php` and `klinge` load `app/Config/paths.php` and `boot/setup.php`, invoking `BlitzPHP\Initializer\Boot::web|klinge|console|test`.
- `config('file.key', $default)`: always pass a default fallback on optional lookups because calling `config('missing.key')` with 1 argument throws `ConfigException`.
- Packages auto-register config, routes, middlewares, and services via `Config\Registrar` and `Config\Services` or `AbstractProvider` subclasses.

### Essential Global Helpers
- `service(string $name, ...$params)` / `single_service(...)` / `container(?string $key = null)`
- `model(string $modelClass)` (cached repository/model instantiation)
- `request()`, `response()`, `redirect()`, `view($name, $data)`, `esc($value)`, `__(string $key, array $args = [])`
- `route(string $alias, ...$params)` / `url_to(...)`
- Path helpers: `root_path()`, `app_path()`, `config_path()`, `storage_path()`, `public_path()`, `view_path()`.

### Critical Locale Rule
- **NEVER** call `$this->request->setLocale(...)` — that method does not exist on `BlitzPHP\Http\Request`.
- Always switch locale through the translator service:
  ```php
  service('translator')->setLocale($locale);
  ```
- Language dictionaries reside in `app/Translations/<locale>/App.php`.
