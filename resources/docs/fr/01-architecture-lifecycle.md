# Architecture & Cycle de vie de l'application

## Structure des répertoires
BlitzPHP supporte trois organisations de projet :
1. **Standard (`app/`)** : `app/Commands`, `app/Config`, `app/Controllers`, `app/Database/Migrations`, `app/Database/Seeds`, `app/Entities`, `app/Helpers`, `app/Listeners`, `app/Middlewares`, `app/Models`, `app/Services`, `app/Translations`, `app/Views`, ainsi que `boot/`, `public/`, `storage/`, `spec/` et `klinge`.
2. **Modulaire (`modules/<Nom>/`)** : chaque module encapsule `Config/routes.php`, `Controllers/`, `Models/`, `Entities/`, `Validations/`, `Resources/`, `Services/`, `Views/`, enregistrés dynamiquement dans `app/Config/autoload.php`.
3. **DDD (`domain/<Contexte>/`)** : contextes métier isolés dans `domain/<Contexte>/` (`Config/routes.php`, `Controllers/`, `Models/`, `Resources/`, `Validations/`, `Services/`) et entités partagées dans `app/Entities/`.

## Séquence d'amorçage (`BlitzPHP\Initializer\Boot`)
Les points d'entrée (`public/index.php` et `klinge`) chargent `app/Config/paths.php` puis `boot/setup.php`, qui exécute `Boot::web()`, `Boot::klinge()`, `Boot::console()` ou `Boot::test()`.
Constantes définies : `ROOTPATH`, `APP_PATH`, `STORAGE_PATH`, `BOOT_PATH`, `TEST_PATH`, `PUBLIC_PATH`, `CONFIG_PATH`, `VIEW_PATH`, `LOG_PATH`, `BLITZ_CORE_VERSION`, `ENVIRONMENT`.

## Conteneur, Services & `Config\Registrar`
- Services partagés via `service('nom', ...$params)` ou non partagés via `single_service('nom', ...$params)`.
- `container(MaClasse::class)` résout les dépendances PHP-DI ; les packages utilisent `AbstractProvider` ou `Config/Services`.
- Les packages publient configs, middlewares, routes et décorateurs via `Config\Registrar`.
- Passez toujours une valeur par défaut lors d'une lecture optionnelle : `config('app.cle', null)` (un appel à 1 argument sur une clé absente lève `ConfigException`).
