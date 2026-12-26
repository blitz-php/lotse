# Événements, Cache PSR-16 & Session HTTP

## Événements (`BlitzPHP\Event\*`, `event()`, `EventListenerInterface`, `Event::emit`)
- Les écouteurs dans `{namespace}/Listeners/` implémentant `BlitzPHP\Contracts\Event\EventListenerInterface` (`listen(EventManagerInterface $manager): void`) sont auto-découverts au démarrage.
- Priorités (`BlitzPHP\Contracts\Event\EventInterface`) : `PRIORITY_LOW = -10`, `PRIORITY_NORMAL = 0`, `PRIORITY_HIGH = 10`. Clé wildcard : `'*'`.
- Déclencher : `event('order:paid', $order, ['amount' => 5000])` (`event()` sans argument retourne l'instance partagée `EventManager`), `service('event')->emit(...)` ou `BlitzPHP\Facades\Event::emit(...)`.
- Événements système intégrés : `app:init`, `pre_system`, `post_controller_constructor`, `post_system`.
- Stopper la propagation via `$event->stopPropagation()` ou en retournant `false`.

## Cache PSR-16 (`BlitzPHP\Facades\Cache`, `cache()`, `service('cache')`)
- Config (`app/Config/cache.php`) : `'file'`, `'redis'`, `'memcached'`, `'wincache'`, `'dummy'`, `'array'`, `'apcu'`, `'fallback_handler'`, `'prefix'`.
- Méthodes : `write($cle, $val, $ttl)`, `writeMany()`, `add()`, `remember($cle, $ttl, fn () => ...)`, `pull()`, `read()`, `has()`, `increment()`, `decrement()`, `delete()`, `deleteMany()`, `deleteMatching($pattern)`, `clear()`.
- Pièges : `deleteMatching()` ne fonctionne que sur `'file'` et `'redis'` ; `clear()` ignore `'prefix'` ; les handlers personnalisés doivent implémenter `CacheInterface` ET étendre `BaseHandler`.

## Session HTTP (`session()`, `service('session')`, `BlitzPHP\Facades\Session`)
- Config (`app/Config/session.php`) : `'file'`, `'database'` (MySQL/PostgreSQL uniquement ; `php klinge session:table` + `migrate`), `'redis'`, `'memcached'`, `'array'`.
- Méthodes : `get()`, `all()`, `has()`, `exists()`, `missing()`, `put()`, `push()`, `pull()`, `flash()`, `reflash()`, `keep()`, `getFlashdata()`, `temp($cle, $val, 300)`, `getTempdata()`, `removeTempdata()`, `remove()`, `close()` (libère le verrou pour les appels AJAX concurrents), `destroy()`.
- Les handlers personnalisés implémentent `\SessionHandlerInterface`, étendent `BlitzPHP\Session\Handlers\BaseHandler` et s'enregistrent via `Session::extend()` dans `app:init`.
