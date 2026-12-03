# Référence Journalisation, Exceptions & Négociation de contenu

## 1. Journalisation (`BlitzPHP\Facades\Log` / `logger()` / Monolog)

Configuré dans `app/Config/log.php` (`name`, `date_format`, `processors`, `handlers`) :
- **8 niveaux RFC 5424** : `emergency`, `alert`, `critical`, `error`, `warning`, `notice`, `info`, `debug`.
- **Processeurs** : `'web'`, `'introspection'`, `'hostname'`, `'process_id'`, `'uid'`, `'memory_usage'`, `'psr'` (interpole `{cle}` depuis `$context['cle']`).
- **Handlers** : `'file'` (fichiers quotidiens `{name}-YYYY-MM-DD.log` dans `LOG_PATH`), `'error'` (`error_log()`), `'email'`, `'telegram'`, `'chrome'`, `'firebug'`, `'browser'`.

```php
use BlitzPHP\Facades\Log;

Log::error('Échec webhook pour {merchant}', [
    'merchant' => $merchantId,
    'status'   => $statusCode,
]);
```

---

## 2. Gestion des Exceptions (`app/Config/exceptions.php`)

- Clés : `log` (`true`), `ignore_codes` (`[404]`), `handlers` (`class-string[]`).
- Selon `ENVIRONMENT` : trace détaillée Whoops en `development`/`testing`, page générique en `production` (la journalisation reste active en production !).
- Exceptions natives :
  - `BlitzPHP\Exceptions\PageNotFoundException::pageNotFound($message)` -> HTTP `404`, rend `app/Views/errors/404.php`
  - `BlitzPHP\Exceptions\RedirectException($uriOrResponse, 302)` -> redirection forcée
  - `BlitzPHP\Exceptions\ConfigException`, `HttpException`, `LoadException`, `ValidationException`
  - Implémentez `HTTPExceptionInterface` pour piloter le code HTTP depuis `getCode()`.

### Handlers d'exceptions personnalisés (enregistrement manuel obligatoire !)
Étendez `Whoops\Handler\Handler` (avec injection DI par constructeur) et déclarez la classe dans `app/Config/exceptions.php` `'handlers'` :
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
        // Notifier puis retourner Handler::DONE (continuer) ou Handler::QUIT (stopper)
        return self::DONE;
    }
}
```

---

## 3. Négociation de contenu (`$request->negotiate()` / `service('negotiator')`)

```php
$media    = $this->request->negotiate('media', ['json', 'xml'], strictMatch: false); // '' si strict et aucun match
$lang     = $this->request->negotiate('language', ['fr', 'en']);
$encoding = $this->request->negotiate('encoding', ['gzip', 'br']);
$charset  = $this->request->negotiate('charset', ['utf-8']);
```
