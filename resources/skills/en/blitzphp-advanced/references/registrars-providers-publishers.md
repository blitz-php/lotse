# Registrars, Providers, Services & Publishers

## 1. `Config\Registrar` (Zero-Config Package Integration)

`BlitzPHP\Config\Config::loadRegistrar()` scans `$locator->search('Config/Registrar.php')` across every registered PSR-4 namespace whenever `config()` initializes.

Any `public static function {configGroup}(): array` is merged into `config('{configGroup}')` **before** `app/Config/{configGroup}.php` (so application config always wins):

- `config(): array` — returns list of publishable config file names in `src/Config/` (discovered by `php klinge config:list`, `config:publish`, and `config:sync`).
- `middlewares(): array` — merges `'aliases'`, `'groups'`, `'globals'`.
- `routes(): array` — registers package routes (used by Schild).
- `view(): array` — registers `ViewDecoratorInterface` classes (used by `blitzphp-vite`).
- `toolbar(): array` — registers debugbar collectors.
- `auth(): array` — extends Schild authenticators/guards (used by `blitz-php/vollmacht`).

## 2. `Config\Services` (`service()` Factory)

Extend `BlitzPHP\Container\Services` (or `BlitzPHP\Database\Config\Services`):

```php
<?php

declare(strict_types=1);

namespace Acme\Mailer\Config;

use Acme\Mailer\MailerClient;
use BlitzPHP\Container\Services as BaseServices;

class Services extends BaseServices
{
    public static function acmeMailer(bool $shared = true): MailerClient
    {
        if ($shared) {
            return static::sharedInstance('acmeMailer');
        }

        return new MailerClient((array) config('acme-mailer', []));
    }
}
```
Notice `static::sharedInstance('acmeMailer')` handles singleton caching automatically; always support `bool $shared = true`.

## 3. `AbstractProvider` (`Providers/` or `Config/Providers`)

`BlitzPHP\Container\Container` discovers `AbstractProvider` subclasses in `Config/Providers` and `Providers/` (priority: vendors -> `config('app.providers')` -> system -> app). Use `register()` for PHP-DI bindings and `boot()` for runtime hooks.

## 4. `Publisher` (`BlitzPHP\Publisher\Publisher`)

Create subclasses in `Publishers/` to copy assets, merge config files, or inject lines into app files when `php klinge publish --namespace="Acme\\Package"` runs:
```php
class AssetsPublisher extends Publisher
{
    protected string $source = __DIR__ . '/../Resources/assets';
    protected string $destination = PUBLIC_PATH . 'vendor/acme';

    public function publish(): bool
    {
        return $this->addPath('/')->merge(true);
    }
}
```
