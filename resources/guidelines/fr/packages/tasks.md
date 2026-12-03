## Planificateur de tâches (`blitz-php/tasks`)

- Déclarez les tâches planifiées dans la closure `'init'` de `app/Config/tasks.php` :
  ```php
  'init' => static function (\BlitzPHP\Tasks\Scheduler $schedule): void {
      $schedule->command('emails:send')->dailyAt('08:00');
      $schedule->job(MonJob::class)->everyFiveMinutes();
      $schedule->call(fn () => /* ... */)->hourly();
  },
  ```
- Cibles supportées : `command()`, `shell()`, `call()`, `event()`, `url()`, `job()`.
- Commandes Klinge : `php klinge tasks:list`, `tasks:run`, `tasks:work`, `tasks:enable`, `tasks:disable`.
