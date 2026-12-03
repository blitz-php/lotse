## Architecture Cœur & Helpers BlitzPHP

### Structures de projets supportées
Les projets BlitzPHP suivent l'une des trois organisations suivantes :
1. **Standard (`app/`)** : `app/{Commands,Config,Controllers,Database/{Migrations,Seeds},Entities,Helpers,Listeners,Middlewares,Models,Services,Translations,Views}`, `boot/`, `public/`, `storage/`, `spec/`, `klinge`.
2. **Modulaire (`modules/<NomModule>/`)** : chaque module regroupe ses `Config/routes.php`, `Controllers/`, `Models/`, `Entities/`, `Validations/`, `Resources/`, `Services/`, `Views/`, auto-découverts via `app/Config/autoload.php`.
3. **DDD (`domain/<Contexte>/`)** : les contextes métier vivent sous `domain/<Contexte>/` (`Config/routes.php`, `Controllers/`, `Models/`, `Resources/`, `Validations/`, `Services/`), et les entités partagées sous `app/Entities/`.

### Amorçage & Configuration
- `public/index.php` et `klinge` chargent `app/Config/paths.php` puis `boot/setup.php` qui lance `BlitzPHP\Initializer\Boot::web|klinge|console|test`.
- `config('fichier.cle', $defaut)` : fournissez toujours une valeur par défaut lors des lectures optionnelles, car `config('cle.absente')` à 1 argument lève `ConfigException`.
- Les packages s'enregistrent automatiquement via `Config\Registrar`, `Config\Services` ou des sous-classes d'`AbstractProvider`.

### Fonctions globales essentielles
- `service(string $name, ...$params)` / `single_service(...)` / `container(?string $key = null)`
- `model(string $modelClass)` (instanciation mise en cache)
- `request()`, `response()`, `redirect()`, `view($name, $data)`, `esc($value)`, `__(string $key, array $args = [])`
- `route(string $alias, ...$params)` / `url_to(...)`
- Helpers de chemins : `root_path()`, `app_path()`, `config_path()`, `storage_path()`, `public_path()`, `view_path()`.

### Règle critique sur la gestion de la langue
- **NE JAMAIS** appeler `$this->request->setLocale(...)` — cette méthode n'existe pas sur `BlitzPHP\Http\Request`.
- Toujours changer la langue via le service de traduction :
  ```php
  service('translator')->setLocale($locale);
  ```
- Les dictionnaires résident dans `app/Translations/<locale>/App.php`.
