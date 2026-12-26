# Services, Configuration & Klinge CLI Reference

## Container & Services

```php
// Shared framework or package service (singleton per request)
$cache      = service('cache');
$logger     = service('logger');
$translator = service('translator');

// Non-shared fresh instance
$http = single_service('httpclient', 'https://api.example.com');

// PHP-DI Container resolution (constructor autowiring)
$paymentService = container(PaymentService::class);
```

Register custom application services in `app/Config/Services.php` (extending `BlitzPHP\Container\Services`) or bind interfaces via `AbstractProvider` subclasses in `app/Providers/`.

## Configuration (`config()`)

BlitzPHP configs are **PHP arrays** validated by `Nette\Schema` (unlike CI4's config classes):
- Read safely with a fallback: `config('app.timezone', 'UTC')`.
- Set dynamically at runtime: `config(['app.locale' => 'fr'])`.
- `.env` overrides config keys using dot notation or standard keys loaded by `DotEnv`.
- **Warning**: calling `config('nonexistent.key')` with **1 argument** throws `BlitzPHP\Exceptions\ConfigException`!

## Path & URL Helpers

- Paths: `root_path()`, `base_path()`, `app_path()`, `config_path()`, `storage_path()`, `public_path()`, `view_path()`, `layout_path()`, `resource_path()`, `lang_path()`, `cache_path()`.
- Assets: `css_url('app')`, `js_url('app')`, `lib_css_url(...)`, `lib_js_url(...)`, `web_url('img/logo.png')`.

## Klinge CLI (`php klinge`)

### Built-in Generators & Inspection
```bash
php klinge                      # List all commands
php klinge about                # Environment, cache & drivers summary
php klinge route:list           # Registered routes table
php klinge config:list          # Published vs package configs
php klinge config:publish       # Publish package configs to app/Config/
php klinge config:sync --list   # Check new keys in published configs
php klinge config:sync <name>   # Sync missing top-level keys into app/Config/<name>.php
php klinge publish              # Run package Publisher classes

php klinge make:controller UsersController
php klinge make:model UserModel
php klinge make:validation StoreUserValidation
php klinge make:middleware TenantMiddleware
php klinge make:migration CreateUsersTable
php klinge make:command SyncInvoicesCommand
php klinge make:mail WelcomeMail
php klinge make:component Alert
```

### Writing a Custom Klinge Command (`app/Commands/SyncInvoicesCommand.php`)
```php
<?php

declare(strict_types=1);

namespace App\Commands;

use BlitzPHP\Cli\Console\Command;

class SyncInvoicesCommand extends Command
{
    protected string $group       = 'Billing';
    protected string $name        = 'billing:sync';
    protected string $description = 'Synchronize pending invoices.';
    protected array $arguments    = ['date' => ['Target date (YYYY-MM-DD)', '']];
    protected array $options      = ['--dry-run' => ['Preview without persisting changes']];

    public function handle(): int
    {
        $dryRun = (bool) $this->option('dry-run', false);
        $this->info('Starting sync...');
        if (! $dryRun && ! $this->confirm('Proceed with database updates?', 'y')) {
            return EXIT_SUCCESS;
        }
        $this->success('Done.');

        return EXIT_SUCCESS;
    }
}
```
Set `protected bool $suppress = true;` when a command outputs machine-readable stdout (such as `lotse:mcp`).
