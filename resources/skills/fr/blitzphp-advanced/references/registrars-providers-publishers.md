# Registrars, Providers, Services & Publishers

## 1. `Config\Registrar` (Intégration zéro-config)

`BlitzPHP\Config\Config::loadRegistrar()` recherche `Config/Registrar.php` dans tous les namespaces PSR-4 enregistrés lors de l'initialisation de `config()`.

Chaque méthode `public static function {groupe}(): array` fusionne ses valeurs dans `config('{groupe}')` **avant** `app/Config/{groupe}.php` (l'application garde toujours la priorité) :

- `config(): array` — liste les fichiers publiables de `src/Config/` (utilisés par `config:list`, `config:publish` et `config:sync`).
- `middlewares(): array` — fusionne `'aliases'`, `'groups'`, `'globals'`.
- `routes(): array` — enregistre des routes (ex. Schild).
- `view(): array` — enregistre des `ViewDecoratorInterface` (ex. `blitzphp-vite`).
- `toolbar(): array` — enregistre des collecteurs debugbar.
- `auth(): array` — étend les authentificateurs/guards Schild (ex. `blitz-php/vollmacht`).

## 2. `Config\Services` (`service()`)

Étendez `BlitzPHP\Container\Services` (ou `BlitzPHP\Database\Config\Services`) :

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
Utilisez `static::sharedInstance(...)` et exposez toujours le paramètre `bool $shared = true`.

## 3. `AbstractProvider` (`Providers/` ou `Config/Providers`)

`BlitzPHP\Container\Container` découvre les sous-classes d'`AbstractProvider` dans `Config/Providers` et `Providers/` (priorité : vendors -> `config('app.providers')` -> system -> app). Utilisez `register()` pour les liaisons PHP-DI et `boot()` pour les hooks.

## 4. `Publisher` (`BlitzPHP\Publisher\Publisher`)

Créez des sous-classes dans `Publishers/` pour copier des assets ou fusionner des fichiers via `php klinge publish --namespace="Acme\\Package"` :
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
