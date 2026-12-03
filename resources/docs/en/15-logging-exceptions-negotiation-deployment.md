# Logging, Exceptions, Content Negotiation & Deployment

## Logging (`BlitzPHP\Facades\Log`, `logger()`, Monolog)
- Config (`app/Config/log.php`): `name`, `date_format`, `processors` (`web`, `introspection`, `hostname`, `process_id`, `uid`, `memory_usage`, `psr`), `handlers` (`file`, `error`, `email`, `telegram`, `chrome`, `firebug`, `browser`).
- 8 RFC 5424 levels: `emergency`, `alert`, `critical`, `error`, `warning`, `notice`, `info`, `debug`.

## Exceptions (`app/Config/exceptions.php`)
- Keys: `log` (`true`), `ignore_codes` (`[404]`), `handlers` (`class-string[]` — NOT auto-discovered!).
- `PageNotFoundException::pageNotFound()`, `RedirectException`, `ConfigException`, `HttpException`, `HTTPExceptionInterface`.
- Custom handlers extend `Whoops\Handler\Handler` with DI constructor injection and return `self::DONE` or `self::QUIT`.

## Content Negotiation (`$request->negotiate()`, `service('negotiator')`)
- `$request->negotiate('media'|'language'|'encoding'|'charset', $supported, $strictMatch)`.

## Environments, Multi-Apps & Deployment
- `ENVIRONMENT`: `'production'`, `'development'`, `'testing'` (unit tests only!).
- Multi-app / moving `app/`: update `app/Config/paths.php`, `public/index.php`, and `composer.json` autoload.
- Deployment: `app.baseURL` trailing `/`, `public/` as DocumentRoot, writable `storage/`, `composer install --optimize-autoloader --no-dev`, `php klinge optimize` (remember to clear cache after config changes).
