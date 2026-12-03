## Task Scheduler (`blitz-php/tasks`)

- Register scheduled tasks inside the `'init'` closure in `app/Config/tasks.php`:
  ```php
  'init' => static function (\BlitzPHP\Tasks\Scheduler $schedule): void {
      $schedule->command('emails:send')->dailyAt('08:00');
      $schedule->job(MyJob::class)->everyFiveMinutes();
      $schedule->call(fn () => /* ... */)->hourly();
  },
  ```
- Supported task targets: `$schedule->command(...)`, `shell(...)`, `call(...)`, `event(...)`, `url(...)`, `job(...)`.
- Klinge commands: `php klinge tasks:list`, `tasks:run`, `tasks:work`, `tasks:enable`, `tasks:disable`.
- State and performance logs are persisted through `blitz-php/parametres`.
