# Architecture & Application Lifecycle

## Directory Structure
BlitzPHP supports three project layouts:
1. **Standard (`app/`)**: `app/Commands`, `app/Config`, `app/Controllers`, `app/Database/Migrations`, `app/Database/Seeds`, `app/Entities`, `app/Helpers`, `app/Listeners`, `app/Middlewares`, `app/Models`, `app/Services`, `app/Translations`, `app/Views`, plus `boot/`, `public/`, `storage/`, `spec/`, and `klinge`.
2. **Modular (`modules/<Name>/`)**: each module encapsulates `Config/routes.php`, `Controllers/`, `Models/`, `Entities/`, `Validations/`, `Resources/`, `Services/`, `Views/`. Registered dynamically in `app/Config/autoload.php`.
3. **DDD (`domain/<BoundedContext>/`)**: domain bounded contexts in `domain/<Context>/` (`Config/routes.php`, `Controllers/`, `Models/`, `Resources/`, `Validations/`, `Services/`) with shared entities in `app/Entities/`.

## Boot Sequence (`BlitzPHP\Initializer\Boot`)
Entrypoints (`public/index.php` and `klinge`) load `app/Config/paths.php` and require `boot/setup.php`, calling `Boot::web()`, `Boot::klinge()`, `Boot::console()`, or `Boot::test()`.
Constants defined during boot: `ROOTPATH`, `APP_PATH`, `STORAGE_PATH`, `BOOT_PATH`, `TEST_PATH`, `PUBLIC_PATH`, `CONFIG_PATH`, `VIEW_PATH`, `LOG_PATH`, `BLITZ_CORE_VERSION`, `ENVIRONMENT`.

## Container, Services & Config\Registrar
- Retrieve shared services via `service('name', ...$params)` or non-shared via `single_service('name', ...$params)`.
- `container(ClassName::class)` resolves PHP-DI entries; packages register bindings via `AbstractProvider` subclasses in `Providers/` or `Config/Services`.
- Packages expose publishable configs, middlewares, routes, and view decorators via `Config\Registrar`.
- Always pass a default fallback when reading optional config keys: `config('app.key', null)` (1-argument `config('missing')` throws `ConfigException`).
