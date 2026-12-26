# Klinge CLI, Tasks Scheduler & Queues

## Klinge CLI (`php klinge`)
- Built-in generators: `make:controller`, `make:model`, `make:entity`, `make:observer`, `make:migration`, `make:validation`, `make:middleware`, `make:command`, `make:mail`, `make:component`, `make:scaffold`.
- Inspection: `about`, `route:list`, `config:list`, `config:publish`, `config:sync`, `publish`.
- Custom commands extend `BlitzPHP\Cli\Console\Command`:
  - Define `$group`, `$name`, `$description`, `$arguments`, `$options`, and `handle()`.
  - Set `protected bool $suppress = true;` to suppress Klinge header banners.

## Task Scheduler (`blitz-php/tasks`)
Define tasks inside `'init'` closure in `app/Config/tasks.php`:
```php
'init' => static function (\BlitzPHP\Tasks\Scheduler $schedule): void {
    $schedule->command('reports:daily')->dailyAt('02:00');
    $schedule->job(SendDigestJob::class)->hourly();
},
```
Run with `php klinge tasks:run` or daemon `php klinge tasks:work`. Inspect with `tasks:list`.

## Queue (`blitz-php/queue`)
Use the modern `BlitzPHP\Queue\Job` API (`devs` branch — ignore outdated `'jobs' => [...]` README examples):
- Extend `BlitzPHP\Queue\Job` and implement `handle(): void`.
- Dispatch via `MyJob::dispatch(...)`, `MyJob::dispatchOn('emails', ...)`, `MyJob::dispatchLater(60, ...)`, `MyJob::dispatchSync(...)`.
- Run worker: `php klinge queue:work`.
