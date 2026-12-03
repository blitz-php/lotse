# PSR-16 Cache & HTTP Session Reference

## 1. Cache (`BlitzPHP\Facades\Cache` / `cache()` / `service('cache')`)

Configured in `app/Config/cache.php`: handlers `'file'`, `'redis'`, `'memcached'`, `'wincache'`, `'dummy'`, `'array'`, `'apcu'`, plus `'fallback_handler'` and `'prefix'`.

```php
// Global helper
$val = cache('stats:daily');
cache(['stats:daily' => $data], 600); // or DateTime: now()->addMinutes(10)

// Facade / Service API
use BlitzPHP\Facades\Cache;

$stats = Cache::remember('dashboard:stats', 300, static fn (): array => $repo->stats());
Cache::write('key', $value, 120);
Cache::add('lock:order:' . $id, true, 30); // returns bool (true only if absent)
Cache::increment('hits');
Cache::decrement('quota', 2);
$once = Cache::pull('one_time_token');    // read & delete
Cache::delete('key');
Cache::deleteMany(['a', 'b']);
Cache::deleteMatching('user:*');          // ONLY works on 'file' and 'redis'!
```

**Critical Cache Gotchas**:
- `deleteMatching(string $pattern)` is **only implemented on `file` and `redis`** (not `memcached` or `wincache`).
- `clear()` deletes **all** entries regardless of configured `prefix`.
- Always pass `$ttl` explicitly (do not rely on `config('cache.ttl')` as a fallback).
- Custom handlers must both implement `BlitzPHP\Cache\CacheInterface` AND extend `BlitzPHP\Cache\Handlers\BaseHandler`.

---

## 2. Session (`session()` / `service('session')` / `BlitzPHP\Facades\Session`)

Configured in `app/Config/session.php`: handlers `'file'`, `'database'` (MySQL/PostgreSQL only; generate table with `php klinge session:table` + `php klinge migrate`), `'redis'`, `'memcached'`, `'array'`. Cookie options (`domain`, `path`, `secure`, `samesite`) live in `app/Config/cookie.php` (`httponly` is always forced true).

```php
// Reading & writing
session()->put('cart.count', 3);
session()->push('user.teams', 'billing');
$count = session('cart.count', 0);
$once  = session()->pull('checkout_step');
session()->has('user_id');     // present and not null
session()->exists('user_id');  // present even if null
session()->missing('user_id');

// Flash & Temp data
session()->flash('success', __('Saved!'));
session()->reflash();
session()->keep(['success']);
session()->temp('otp_verified', true, 300); // expires after 300s (default)
session()->removeTempdata('otp_verified');

// Concurrency & Destruction
session()->close();   // release session lock early before heavy/AJAX work!
session()->destroy(); // permanently destroy session (must be last session call)
```

Custom handlers must implement `\SessionHandlerInterface` and extend `BlitzPHP\Session\Handlers\BaseHandler`, registered via `Session::extend('name', MyHandler::class)` inside an `app:init` listener.
