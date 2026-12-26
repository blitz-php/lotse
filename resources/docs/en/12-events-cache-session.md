# Events, PSR-16 Cache & HTTP Session

## Events (`BlitzPHP\Event\*`, `event()`, `EventListenerInterface`, `Event::emit`)
- Listeners in `{namespace}/Listeners/` implementing `BlitzPHP\Contracts\Event\EventListenerInterface` (`listen(EventManagerInterface $manager): void`) are auto-discovered at boot.
- Priorities (`BlitzPHP\Contracts\Event\EventInterface`): `PRIORITY_LOW = -10`, `PRIORITY_NORMAL = 0`, `PRIORITY_HIGH = 10`. Wildcard listener key: `'*'`.
- Emit via `event('order:paid', $order, ['amount' => 5000])` (calling `event()` with no arguments returns the shared `EventManager`), `service('event')->emit(...)`, or `BlitzPHP\Facades\Event::emit(...)`.
- Built-in lifecycle hooks: `app:init`, `pre_system`, `post_controller_constructor`, `post_system`.
- Stop propagation with `$event->stopPropagation()` or returning `false`.

## PSR-16 Cache (`BlitzPHP\Facades\Cache`, `cache()`, `service('cache')`)
- Config (`app/Config/cache.php`): `'file'`, `'redis'`, `'memcached'`, `'wincache'`, `'dummy'`, `'array'`, `'apcu'`, `'fallback_handler'`, `'prefix'`.
- Methods: `write($key, $val, $ttl)`, `writeMany()`, `add()`, `remember($key, $ttl, fn () => ...)`, `pull()`, `read()`, `has()`, `increment()`, `decrement()`, `delete()`, `deleteMany()`, `deleteMatching($pattern)`, `clear()`.
- Gotchas: `deleteMatching()` only works on `'file'` and `'redis'`; `clear()` ignores `'prefix'`; custom handlers must implement `CacheInterface` AND extend `BaseHandler`.

## HTTP Session (`session()`, `service('session')`, `BlitzPHP\Facades\Session`)
- Config (`app/Config/session.php`): `'file'`, `'database'` (MySQL/PostgreSQL only; `php klinge session:table` + `migrate`), `'redis'`, `'memcached'`, `'array'`.
- Methods: `get()`, `all()`, `has()`, `exists()`, `missing()`, `put()`, `push()`, `pull()`, `flash()`, `reflash()`, `keep()`, `getFlashdata()`, `temp($key, $val, 300)`, `getTempdata()`, `removeTempdata()`, `remove()`, `close()` (release lock early for AJAX concurrency), `destroy()`.
- Custom handlers implement `\SessionHandlerInterface` + extend `BlitzPHP\Session\Handlers\BaseHandler` and register via `Session::extend()` inside `app:init`.
