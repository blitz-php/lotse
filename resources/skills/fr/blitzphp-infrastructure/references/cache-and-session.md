# Référence Cache PSR-16 & Session HTTP

## 1. Cache (`BlitzPHP\Facades\Cache` / `cache()` / `service('cache')`)

Configuré dans `app/Config/cache.php` : pilotes `'file'`, `'redis'`, `'memcached'`, `'wincache'`, `'dummy'`, `'array'`, `'apcu'`, plus `'fallback_handler'` et `'prefix'`.

```php
// Helper global
$val = cache('stats:daily');
cache(['stats:daily' => $data], 600); // ou DateTime : now()->addMinutes(10)

// Facade / Service
use BlitzPHP\Facades\Cache;

$stats = Cache::remember('dashboard:stats', 300, static fn (): array => $repo->stats());
Cache::write('key', $value, 120);
Cache::add('lock:order:' . $id, true, 30); // retourne bool (true uniquement si absent)
Cache::increment('hits');
Cache::decrement('quota', 2);
$once = Cache::pull('one_time_token');    // lit et supprime
Cache::delete('key');
Cache::deleteMany(['a', 'b']);
Cache::deleteMatching('user:*');          // UNIQUEMENT 'file' et 'redis' !
```

**Pièges critiques du Cache** :
- `deleteMatching(string $pattern)` n'est implémenté que sur **`file` et `redis`** (pas `memcached` ni `wincache`).
- `clear()` vide **toutes** les entrées sans tenir compte de `prefix`.
- Passez toujours `$ttl` explicitement lors de l'écriture.
- Un handler personnalisé doit implémenter `BlitzPHP\Cache\CacheInterface` ET étendre `BlitzPHP\Cache\Handlers\BaseHandler`.

---

## 2. Session (`session()` / `service('session')` / `BlitzPHP\Facades\Session`)

Configuré dans `app/Config/session.php` : pilotes `'file'`, `'database'` (MySQL/PostgreSQL uniquement ; générez la table via `php klinge session:table` + `php klinge migrate`), `'redis'`, `'memcached'`, `'array'`. Les options de cookie (`domain`, `path`, `secure`, `samesite`) proviennent de `app/Config/cookie.php` (`httponly` est toujours forcé à `true`).

```php
// Lecture & écriture
session()->put('cart.count', 3);
session()->push('user.teams', 'billing');
$count = session('cart.count', 0);
$once  = session()->pull('checkout_step');
session()->has('user_id');     // présent et non null
session()->exists('user_id');  // présent même si null
session()->missing('user_id');

// Flash & Tempdata
session()->flash('success', __('Enregistré !'));
session()->reflash();
session()->keep(['success']);
session()->temp('otp_verified', true, 300); // expire après 300s (défaut)
session()->removeTempdata('otp_verified');

// Concurrence & Destruction
session()->close();   // libère le verrou session avant un traitement lourd / AJAX !
session()->destroy(); // détruit définitivement la session (doit être le dernier appel)
```

Les handlers personnalisés doivent implémenter `\SessionHandlerInterface`, étendre `BlitzPHP\Session\Handlers\BaseHandler` et être enregistrés via `Session::extend('nom', MonHandler::class)` dans un écouteur `app:init`.
