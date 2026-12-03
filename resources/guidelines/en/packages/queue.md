## Queue (`blitz-php/queue`)

- **Important**: Always use the modern `BlitzPHP\Queue\Job` API (`devs` branch), NOT legacy array-map `jobs` config from outdated README examples.
- Create jobs extending `BlitzPHP\Queue\Job` (uses `Dispatchable`, `InteractsWithQueue`, `SerializesModels`) and implement `public function handle(): void`.
- Dispatch jobs cleanly:
  - `MyJob::dispatch($payload)`
  - `MyJob::dispatchOn('emails', $payload)`
  - `MyJob::dispatchLater(60, $payload)`
  - `MyJob::dispatchSync($payload)`
- Supported drivers in `app/Config/queue.php`: `database` (`queue_jobs`, `queue_failed_jobs`, `queue_job_batches`), `sync`, `null`, `failover`.
- Run worker via `php klinge queue:work`.
