# Utilities, Helpers, Facades, Contracts & Constants

## `BlitzPHP\Utilities\*`, `Formatter` & `Timer`
- `BlitzPHP\Utilities\Iterable\Arr` (dot notation, CakePHP Hash paths, functional helpers).
- `BlitzPHP\Utilities\Iterable\Collection` & `LazyCollection` (`collect()`).
- `BlitzPHP\Utilities\DateTime\Date` & `Holiday` (`now()`, `parse()`, `diffForHumans()`, `addBusinessDays()`, `setTestNow()`, FR/CM/US holidays).
- `BlitzPHP\Utilities\String\Text` & `Stringable` (`Text::of()`, `slug()`, `camel()`, `snake()`, `studly()`, `mask()`, `markdown()`, `freezeUuids()`).
- `BlitzPHP\Utilities\String\Uuid` (`v1()`–`v8()`, `isValid()`, `toBinary()`).
- `BlitzPHP\Utilities\String\Inflector` (EN/FR `pluralize()`, `singularize()`, `tableize()`, `classify()`).
- `BlitzPHP\Utilities\Helpers` (`dataGet()`, `dataSet()`, `retry()`, `throwIf()`, `invade()`, `esc()`, `purify()`) & `BlitzPHP\Utilities\Jwt`.
- `BlitzPHP\Formatter\Formatter::type('json'|'xml'|'csv'|'array')` and `BlitzPHP\Debug\Timer` (`timer()`).

## Helpers (`helper()`), Facades & Contracts
- Auto-loaded: `common.php` + `kint.php` (`dd`, `dump`, `d`, `trace`) + `url` (`url()`, `route()`, `action()`).
- Load via `helper(...)`: `assets`, `date`, `filesystem`, `inflector`, `number`, `path`, `scl`, `url`.
- `BlitzPHP\Facades\*` (22 facades: `Builder`, `Cache`, `Config`, `Container`, `Cookie`, `Crypt`, `Db`, `Event`, `Fs`, `Http`, `Lang`, `Log`, `Mail`, `Password`, `Redirect`, `Request`, `Response`, `Route`, `Session`, `Storage`, `Url`, `Validator`, `View`) — always return shared instances!
- `BlitzPHP\Container\AbstractProvider::definitions()` (`public static`, preferred for PHP-DI compilation) vs `register()`.
- `blitz-php/contracts` interfaces: `CacheInterface`, `ContainerInterface`, `ConnectionInterface`, `EventListenerInterface`, `EventManagerInterface`, `MailerInterface`, `SessionInterface`, `EncrypterInterface`, `HasherInterface`, `RendererInterface`, `ViewDecoratorInterface`.
- Constants: `ROOTPATH`, `APP_PATH`, `CONFIG_PATH`, `STORAGE_PATH`, `LOG_PATH`, `PUBLIC_PATH`, `WEBROOT`, `SECOND`..`DECADE`, `EXIT_SUCCESS`..`EXIT_DATABASE`.
