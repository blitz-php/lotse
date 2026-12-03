# Utilitaires, Helpers, Facades, Contrats & Constantes

## `BlitzPHP\Utilities\*`, `Formatter` & `Timer`
- `BlitzPHP\Utilities\Iterable\Arr` (notation pointée, chemins CakePHP Hash, helpers fonctionnels).
- `BlitzPHP\Utilities\Iterable\Collection` & `LazyCollection` (`collect()`).
- `BlitzPHP\Utilities\DateTime\Date` & `Holiday` (`now()`, `parse()`, `diffForHumans()`, `addBusinessDays()`, `setTestNow()`, jours fériés FR/CM/US).
- `BlitzPHP\Utilities\String\Text` & `Stringable` (`Text::of()`, `slug()`, `camel()`, `snake()`, `studly()`, `mask()`, `markdown()`, `freezeUuids()`).
- `BlitzPHP\Utilities\String\Uuid` (`v1()`–`v8()`, `isValid()`, `toBinary()`).
- `BlitzPHP\Utilities\String\Inflector` (EN/FR `pluralize()`, `singularize()`, `tableize()`, `classify()`).
- `BlitzPHP\Utilities\Helpers` (`dataGet()`, `dataSet()`, `retry()`, `throwIf()`, `invade()`, `esc()`, `purify()`) & `BlitzPHP\Utilities\Jwt`.
- `BlitzPHP\Formatter\Formatter::type('json'|'xml'|'csv'|'array')` et `BlitzPHP\Debug\Timer` (`timer()`).

## Helpers (`helper()`), Facades & Contrats
- Auto-chargés : `common.php` + `kint.php` (`dd`, `dump`, `d`, `trace`) + `url` (`url()`, `route()`, `action()`).
- Chargeables via `helper(...)` : `assets`, `date`, `filesystem`, `inflector`, `number`, `path`, `scl`, `url`.
- `BlitzPHP\Facades\*` (22 facades : `Builder`, `Cache`, `Config`, `Container`, `Cookie`, `Crypt`, `Db`, `Event`, `Fs`, `Http`, `Lang`, `Log`, `Mail`, `Password`, `Redirect`, `Request`, `Response`, `Route`, `Session`, `Storage`, `Url`, `Validator`, `View`) — retournent toujours une instance partagée !
- `BlitzPHP\Container\AbstractProvider::definitions()` (`public static`, recommandé pour la compilation PHP-DI) vs `register()`.
- Contrats `blitz-php/contracts` : `CacheInterface`, `ContainerInterface`, `ConnectionInterface`, `EventListenerInterface`, `EventManagerInterface`, `MailerInterface`, `SessionInterface`, `EncrypterInterface`, `HasherInterface`, `RendererInterface`, `ViewDecoratorInterface`.
- Constantes : `ROOTPATH`, `APP_PATH`, `CONFIG_PATH`, `STORAGE_PATH`, `LOG_PATH`, `PUBLIC_PATH`, `WEBROOT`, `SECOND`..`DECADE`, `EXIT_SUCCESS`..`EXIT_DATABASE`.
