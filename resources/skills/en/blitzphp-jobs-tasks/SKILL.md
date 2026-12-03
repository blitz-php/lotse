---
name: blitzphp-jobs-tasks
description: Asynchronous jobs (blitz-php/queue), cron scheduling (blitz-php/tasks), persistent settings (blitz-php/parametres), HTTP client (blitz-php/http-client), and OAuth social login (blitz-php/socialite) in BlitzPHP. Activates on mentions of "Queue", "Job::dispatch", "Scheduler", "tasks.php", "parametre()", "httpclient", or "Socialite".
version: 2.0.0
---

# BlitzPHP Jobs, Tasks, Parametres, HTTP Client & Socialite

This skill covers BlitzPHP's companion infrastructure packages: **Queue** (`devs` Laravel-like `Job` API), **Tasks** (CI4 Tasks scheduler), **Parametres** (CI4 Settings), **HttpClient** (Laravel HTTP Client over Guzzle), and **Socialite** (OAuth social login).

> **Related skills**: `blitzphp-core` for services & Klinge commands, `blitzphp-api` for offloading slow webhook work to queues.

## Reference Documents

| Reference | When to read |
|---|---|
| `references/queue-and-tasks.md` | `BlitzPHP\Queue\Job`, `dispatch*()`, `queue:work`, `Scheduler` in `app/Config/tasks.php`, `tasks:*` |
| `references/parametres-http-socialite.md` | `parametre()` read/write traps, `service('httpclient', ..., false)`, `Socialite::driver()` |

---

## Core Rules (With Reasons)

1. **Use `BlitzPHP\Queue\Job` (`devs` branch), NEVER legacy `'jobs' => [...]` config arrays** — the queue package was rewritten to Laravel-style dispatchable jobs; its old README does not match the code.
2. **Keep jobs & scheduled tasks thin** — gather/deserialize arguments and call a dedicated `Service` (or invokable Action) so business logic stays testable without running a worker.
3. **Pass `$shared = false` to `service('httpclient', $baseUrl, false)`** — `Services::httpclient()` defaults to `$shared = true`, so calling it with different base URLs mutates the same singleton `Request`!
4. **Never pass `null` as a 2nd argument to `parametre()` intending a default value** — `parametre('app.foo', null)` **writes** `null`! Use `service('parametres')->get('app.foo', default: 'bar')`.
5. **Always check `$response->successful()` / `$response->failed()` or call `->throw()`** on `BlitzPHP\HttpClient\Request` because `http_errors` defaults to `false`.

---

## Quick Reference

```php
// Queue Job (app/Jobs/SendReceiptJob.php)
SendReceiptJob::dispatch($orderId);
SendReceiptJob::dispatchOn('emails', $orderId);
SendReceiptJob::dispatchLater(60, $orderId);

// Scheduler (app/Config/tasks.php -> 'init')
$schedule->command('reports:daily')->dailyAt('07:30');
$schedule->job(SendReceiptJob::class)->everyFiveMinutes();

// Parametres (dot notation mandatory!)
$siteName = service('parametres')->get('app.name', default: 'BlitzPHP');
parametre('app.maintenance', true); // writes true

// HTTP Client (non-shared instance!)
$res = service('httpclient', 'https://api.stripe.com', false)
    ->withToken($secret)
    ->retry(3, 200)
    ->post('/v1/charges', $payload)
    ->throw();
```

---

## ❌ Anti-Patterns

- ❌ Using `service('queue')->push('queueName', 'my-example', ...)` from the outdated `queue/README.md`.
- ❌ Calling `setting('app.name')` instead of `parametre('app.name')`.
- ❌ Calling `parametre('key_without_dot')` (throws `InvalidArgumentException`).
- ❌ Calling `service('httpclient', $urlA)` followed by `service('httpclient', $urlB)` without `shared: false`.
- ❌ Forgetting `->throw()` or `$response->failed()` checks on HTTP client responses.
