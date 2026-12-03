# Queue (`blitz-php/queue`) & Task Scheduler (`blitz-php/tasks`)

## Writing & Dispatching Jobs (`BlitzPHP\Queue\Job`)

```php
<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Services\InvoiceService;
use BlitzPHP\Queue\Job;

class GenerateInvoicePdfJob extends Job
{
    public function __construct(
        private readonly int $invoiceId,
    ) {
    }

    public function handle(): void
    {
        container(InvoiceService::class)->generatePdf($this->invoiceId);
    }
}
```

### Dispatch Helpers (`Dispatchable` Trait)
```php
GenerateInvoicePdfJob::dispatch($invoiceId);
GenerateInvoicePdfJob::dispatchOn('pdfs', $invoiceId);
GenerateInvoicePdfJob::dispatchLater(120, $invoiceId);        // delay in seconds
GenerateInvoicePdfJob::dispatchLaterOn('pdfs', 120, $invoiceId);
GenerateInvoicePdfJob::dispatchSync($invoiceId);              // immediate execution
```
Inside `handle()`, `InteractsWithQueue` provides `$this->attempts()`, `$this->delete()`, `$this->fail($ex)`, `$this->release($delay)`.

### Drivers & Worker
- Config: `app/Config/queue.php` (`database`, `sync`, `null`, `failover`).
- Tables (`CreateQueueTables` migration): `queue_jobs`, `queue_failed_jobs`, `queue_job_batches`.
- Start worker: `php klinge queue:work`.

---

## Scheduled Tasks (`blitz-php/tasks`)

Register tasks inside `'init'` in `app/Config/tasks.php`:
```php
<?php

declare(strict_types=1);

use App\Jobs\CleanupTempFilesJob;
use BlitzPHP\Tasks\Scheduler;

return [
    'log_performance'    => true,
    'max_logs_per_task'  => 10,
    'init'               => static function (Scheduler $schedule): void {
        $schedule->command('billing:sync')->dailyAt('02:00');
        $schedule->job(CleanupTempFilesJob::class)->hourly();
        $schedule->call(static fn () => cache()->deleteMatching('tmp_*'))->weekly();
        $schedule->url('https://healthchecks.io/ping/xxx')->everyFiveMinutes();
        $schedule->event('maintenance:digest')->monthly();
    },
];
```

### Klinge Commands
```bash
php klinge tasks:list
php klinge tasks:run
php klinge tasks:run --task="billing:sync"
php klinge tasks:work       # daemon loop (requires symfony/process:^7.2)
php klinge tasks:enable
php klinge tasks:disable
```
Note: `tasks:enable`/`tasks:disable` and task execution logs are persisted via `blitz-php/parametres`.
