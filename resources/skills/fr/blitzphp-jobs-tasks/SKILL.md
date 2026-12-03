---
name: blitzphp-jobs-tasks
description: Files d'attente asynchrones (blitz-php/queue), planification cron (blitz-php/tasks), paramètres persistants (blitz-php/parametres), client HTTP (blitz-php/http-client) et connexion sociale OAuth (blitz-php/socialite) dans BlitzPHP. S'active sur "Queue", "Job::dispatch", "Scheduler", "tasks.php", "parametre()", "httpclient" ou "Socialite".
version: 2.0.0
---

# BlitzPHP Jobs, Tasks, Parametres, Client HTTP & Socialite

Ce skill couvre les briques d'infrastructure de BlitzPHP : **Queue** (API `Job` moderne de la branche `devs` inspirée de Laravel), **Tasks** (planificateur CI4 Tasks), **Parametres** (CI4 Settings), **HttpClient** (client HTTP Laravel sur Guzzle) et **Socialite** (OAuth social).

> **Skills associés** : `blitzphp-core` pour les services & Klinge, `blitzphp-api` pour déléguer les traitements lents des webhooks aux files d'attente.

## Documents de référence

| Référence | Quand la lire |
|---|---|
| `references/queue-and-tasks.md` | `BlitzPHP\Queue\Job`, `dispatch*()`, `queue:work`, `Scheduler` dans `app/Config/tasks.php`, `tasks:*` |
| `references/parametres-http-socialite.md` | Pièges lecture/écriture de `parametre()`, `service('httpclient', ..., false)`, `Socialite::driver()` |

---

## Règles essentielles (avec justification)

1. **Utilisez `BlitzPHP\Queue\Job` (branche `devs`), JAMAIS l'ancien format `'jobs' => [...]`** — `queue` a été réécrit avec des jobs dispatchables façon Laravel ; l'ancien README est obsolète.
2. **Gardez vos jobs et tâches légers** — désérialisez les identifiants et appelez un `Service` (ou une Action) afin que la logique reste testable hors worker.
3. **Passez `$shared = false` à `service('httpclient', $baseUrl, false)`** — `Services::httpclient()` est un singleton par défaut ; sans `false`, deux appels avec des `baseUrl` différentes s'écrasent !
4. **Ne passez jamais `null` en 2e argument de `parametre()` pour lire avec une valeur par défaut** — `parametre('app.foo', null)` **écrit** `null` ! Utilisez `service('parametres')->get('app.foo', default: 'bar')`.
5. **Vérifiez toujours `$response->successful()` / `$response->failed()` ou appelez `->throw()`** sur `BlitzPHP\HttpClient\Request` (`http_errors` vaut `false` par défaut).

---

## Aide-mémoire rapide

```php
// Queue Job (app/Jobs/SendReceiptJob.php)
SendReceiptJob::dispatch($orderId);
SendReceiptJob::dispatchOn('emails', $orderId);
SendReceiptJob::dispatchLater(60, $orderId);

// Planificateur (app/Config/tasks.php -> 'init')
$schedule->command('reports:daily')->dailyAt('07:30');
$schedule->job(SendReceiptJob::class)->everyFiveMinutes();

// Parametres (notation pointée obligatoire !)
$siteName = service('parametres')->get('app.name', default: 'BlitzPHP');
parametre('app.maintenance', true); // écrit true

// Client HTTP (instance non partagée !)
$res = service('httpclient', 'https://api.stripe.com', false)
    ->withToken($secret)
    ->retry(3, 200)
    ->post('/v1/charges', $payload)
    ->throw();
```

---

## ❌ Anti-patterns

- ❌ Utiliser `service('queue')->push('queueName', 'my-example', ...)` issu de l'ancien `queue/README.md`.
- ❌ Appeler `setting('app.name')` au lieu de `parametre('app.name')`.
- ❌ Appeler `parametre('cle_sans_point')` (lève `InvalidArgumentException`).
- ❌ Appeler `service('httpclient', $urlA)` puis `service('httpclient', $urlB)` sans `shared: false`.
- ❌ Oublier `->throw()` ou `$response->failed()` sur les réponses HTTP.
