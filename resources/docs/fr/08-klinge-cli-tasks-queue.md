# CLI Klinge, Planificateur Tasks & Files Queue

## CLI Klinge (`php klinge`)
- Générateurs : `make:controller`, `make:model`, `make:entity`, `make:observer`, `make:migration`, `make:validation`, `make:middleware`, `make:command`, `make:mail`, `make:component`, `make:scaffold`.
- Inspection : `about`, `route:list`, `config:list`, `config:publish`, `config:sync`, `publish`.
- Les commandes personnalisées étendent `BlitzPHP\Cli\Console\Command` (`$group`, `$name`, `$description`, `$arguments`, `$options`, `handle()`). Définissez `protected bool $suppress = true;` pour masquer l'en-tête.

## Planificateur de tâches (`blitz-php/tasks`)
Déclarez vos tâches dans `'init'` dans `app/Config/tasks.php` :
```php
'init' => static function (\BlitzPHP\Tasks\Scheduler $schedule): void {
    $schedule->command('reports:daily')->dailyAt('02:00');
    $schedule->job(SendDigestJob::class)->hourly();
},
```
Exécution : `php klinge tasks:run` ou `php klinge tasks:work`. Liste : `tasks:list`.

## Files d'attente (`blitz-php/queue`)
Utilisez l'API moderne `BlitzPHP\Queue\Job` (branche `devs` — ignorez les anciens exemples de README avec `'jobs' => [...]`) :
- Étendez `BlitzPHP\Queue\Job` et implémentez `handle(): void`.
- Dispatchez via `MonJob::dispatch(...)`, `MonJob::dispatchOn('emails', ...)`, `MonJob::dispatchLater(60, ...)`, `MonJob::dispatchSync(...)`.
- Worker : `php klinge queue:work`.
