# Référence Queue (`blitz-php/queue`) & Planificateur (`blitz-php/tasks`)

## Créer et dispatcher des Jobs (`BlitzPHP\Queue\Job`)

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

### Méthodes de dispatch (`Dispatchable`)
```php
GenerateInvoicePdfJob::dispatch($invoiceId);
GenerateInvoicePdfJob::dispatchOn('pdfs', $invoiceId);
GenerateInvoicePdfJob::dispatchLater(120, $invoiceId);        // délai en secondes
GenerateInvoicePdfJob::dispatchLaterOn('pdfs', 120, $invoiceId);
GenerateInvoicePdfJob::dispatchSync($invoiceId);              // exécution synchrone immédiate
```
Dans `handle()`, `InteractsWithQueue` fournit `$this->attempts()`, `$this->delete()`, `$this->fail($ex)`, `$this->release($delay)`.

### Pilotes & Worker
- Config : `app/Config/queue.php` (`database`, `sync`, `null`, `failover`).
- Tables (`CreateQueueTables`) : `queue_jobs`, `queue_failed_jobs`, `queue_job_batches`.
- Worker : `php klinge queue:work`.

---

## Tâches planifiées (`blitz-php/tasks`)

Déclarez vos tâches dans `'init'` dans `app/Config/tasks.php` :
```php
<?php

declare(strict_types=1);

use App\Jobs\CleanupTempFilesJob;
use BlitzPHP\Tasks\Scheduler;

return [
    'log_performance'   => true,
    'max_logs_per_task' => 10,
    'init'              => static function (Scheduler $schedule): void {
        $schedule->command('billing:sync')->dailyAt('02:00');
        $schedule->job(CleanupTempFilesJob::class)->hourly();
        $schedule->call(static fn () => cache()->deleteMatching('tmp_*'))->weekly();
        $schedule->url('https://healthchecks.io/ping/xxx')->everyFiveMinutes();
        $schedule->event('maintenance:digest')->monthly();
    },
];
```

### Commandes Klinge
```bash
php klinge tasks:list
php klinge tasks:run
php klinge tasks:run --task="billing:sync"
php klinge tasks:work       # boucle démon (requiert symfony/process:^7.2)
php klinge tasks:enable
php klinge tasks:disable
```
`tasks:enable`/`tasks:disable` et les journaux d'exécution sont stockés via `blitz-php/parametres`.
