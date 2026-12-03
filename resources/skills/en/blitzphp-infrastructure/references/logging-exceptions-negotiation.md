# Logging, Exceptions & Content Negotiation Reference

## 1. Logging (`BlitzPHP\Facades\Log` / `logger()` / Monolog)

Configured in `app/Config/log.php` (`name`, `date_format`, `processors`, `handlers`):
- **8 RFC 5424 levels**: `emergency`, `alert`, `critical`, `error`, `warning`, `notice`, `info`, `debug`.
- **Processors**: `'web'`, `'introspection'`, `'hostname'`, `'process_id'`, `'uid'`, `'memory_usage'`, `'psr'` (interpolates `{key}` from `$context['key']`).
- **Handlers**: `'file'` (Monolog rotating daily files `{name}-YYYY-MM-DD.log` in `LOG_PATH`), `'error'` (`error_log()`), `'email'`, `'telegram'`, `'chrome'`, `'firebug'`, `'browser'`.

```php
use BlitzPHP\Facades\Log;

Log::error('Webhook delivery failed for {merchant}', [
    'merchant' => $merchantId,
    'status'   => $statusCode,
]);
```

---

## 2. Exception Handling (`app/Config/exceptions.php`)

- Keys: `log` (`true`), `ignore_codes` (`[404]`), `handlers` (`class-string[]`).
- Environment behavior: detailed Whoops trace in `development`/`testing`, generic error view in `production` (logging remains active in production!).
- Built-in exceptions:
  - `BlitzPHP\Exceptions\PageNotFoundException::pageNotFound($message)` -> HTTP `404`, renders `app/Views/errors/404.php`
  - `BlitzPHP\Exceptions\RedirectException($uriOrResponse, 302)` -> forces redirect
  - `BlitzPHP\Exceptions\ConfigException`, `HttpException`, `LoadException`, `ValidationException`
  - Implement `HTTPExceptionInterface` on custom exceptions to drive the HTTP status code from `getCode()`.

### Custom Exception Handlers (Manual Registration Required!)
Extend `Whoops\Handler\Handler`, inject dependencies via constructor (DI-resolved), and register in `app/Config/exceptions.php` `'handlers'`:
```php
<?php

declare(strict_types=1);

namespace App\Exceptions\Handlers;

use BlitzPHP\Contracts\Mail\MailerInterface;
use Whoops\Handler\Handler;

class NotifyOpsHandler extends Handler
{
    public function __construct(private readonly MailerInterface $mail)
    {
    }

    public function handle(): ?int
    {
        $exception = $this->getException();
        // Notify ops, then return Handler::DONE to continue or Handler::QUIT to stop
        return self::DONE;
    }
}
```

---

## 3. Content Negotiation (`$request->negotiate()` / `service('negotiator')`)

```php
$media    = $this->request->negotiate('media', ['json', 'xml'], strictMatch: false); // returns '' if strict & no match
$lang     = $this->request->negotiate('language', ['fr', 'en']);
$encoding = $this->request->negotiate('encoding', ['gzip', 'br']);
$charset  = $this->request->negotiate('charset', ['utf-8']);
```
