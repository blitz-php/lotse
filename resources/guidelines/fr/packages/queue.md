## Files d'attente Queue (`blitz-php/queue`)

- **Important** : utilisez l'API moderne `BlitzPHP\Queue\Job` (branche `devs`), PAS l'ancien format par tableau `'jobs' => [...]` d'un README obsolète.
- Créez des jobs étendant `BlitzPHP\Queue\Job` (`Dispatchable`, `InteractsWithQueue`, `SerializesModels`) avec `public function handle(): void`.
- Dispatch : `MonJob::dispatch($payload)`, `MonJob::dispatchOn('emails', $payload)`, `MonJob::dispatchLater(60, $payload)`, `MonJob::dispatchSync($payload)`.
- Pilotes dans `app/Config/queue.php` : `database` (`queue_jobs`, `queue_failed_jobs`, `queue_job_batches`), `sync`, `null`, `failover`.
- Lancez le worker via `php klinge queue:work`.
