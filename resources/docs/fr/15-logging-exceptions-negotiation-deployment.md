# Journalisation, Exceptions, Négociation de contenu & Déploiement

## Journalisation (`BlitzPHP\Facades\Log`, `logger()`, Monolog)
- Config (`app/Config/log.php`) : `name`, `date_format`, `processors` (`web`, `introspection`, `hostname`, `process_id`, `uid`, `memory_usage`, `psr`), `handlers` (`file`, `error`, `email`, `telegram`, `chrome`, `firebug`, `browser`).
- 8 niveaux RFC 5424 : `emergency`, `alert`, `critical`, `error`, `warning`, `notice`, `info`, `debug`.

## Exceptions (`app/Config/exceptions.php`)
- Clés : `log` (`true`), `ignore_codes` (`[404]`), `handlers` (`class-string[]` — NON auto-découverts !).
- `PageNotFoundException::pageNotFound()`, `RedirectException`, `ConfigException`, `HttpException`, `HTTPExceptionInterface`.
- Les handlers personnalisés étendent `Whoops\Handler\Handler` (DI constructeur) et retournent `self::DONE` ou `self::QUIT`.

## Négociation de contenu (`$request->negotiate()`, `service('negotiator')`)
- `$request->negotiate('media'|'language'|'encoding'|'charset', $supported, $strictMatch)`.

## Environnements, Multi-applications & Déploiement
- `ENVIRONMENT` : `'production'`, `'development'`, `'testing'` (tests uniquement !).
- Multi-app / déplacer `app/` : mettez à jour `app/Config/paths.php`, `public/index.php` et `composer.json`.
- Déploiement : slash final `/` sur `app.baseURL`, `public/` en DocumentRoot, `storage/` en écriture, `composer install --optimize-autoloader --no-dev`, `php klinge optimize` (pensez à vider le cache après modification de config).
