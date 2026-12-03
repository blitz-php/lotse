# Container, Providers, Facades & Contracts Reference

## 1. PHP-DI Container & Providers (`BlitzPHP\Container\*`)

BlitzPHP uses **PHP-DI** with constructor autowiring, `#[Inject]`, and PSR-11 (`Psr\Container\ContainerInterface`).

### Service Providers (`app/Providers/` or `{namespace}/Providers/`)
Providers extend `BlitzPHP\Container\AbstractProvider` and are auto-discovered across all registered PSR-4 namespaces:

```php
<?php

declare(strict_types=1);

namespace App\Providers;

use App\Contracts\PaymentGatewayInterface;
use App\Services\StripeGateway;
use BlitzPHP\Container\AbstractProvider;

class AppProvider extends AbstractProvider
{
    /**
     * Preferred for production: static definitions remain compatible with compiled PHP-DI containers.
     */
    public static function definitions(): array
    {
        return [
            PaymentGatewayInterface::class => \DI\autowire(StripeGateway::class),
        ];
    }

    /**
     * Dynamic bindings (NOTE: calling set()/add() here disables PHP-DI compilation).
     */
    public function register(): void
    {
        // Use definitions() whenever possible
    }

    public static function aliases(): array
    {
        return [];
    }
}
```

### Container API (`service('container')` or `BlitzPHP\Facades\Container`)
- `container()->get($id)` — PSR-11 shared resolution.
- `container()->make(string $class, array $params = [])` — creates a fresh instance with overrides.
- `container()->call(callable $fn)` — invokes callable with automatic DI.
- `container()->injectOn(object $instance)` — property/setter injection (`#[Inject]`) on an existing object.
- `container()->bound($id): bool`, `set($key, $val)`, `add($abstract, $concrete)`, `addIf($abstract, $concrete)`.

**Binding priority (lowest -> highest)**: Autowiring -> PHP Attributes (`#[Inject]`) -> `definitions()` (`App` > BlitzPHP > Composer packages) -> `$container->set()`/`add()`.

### Class Aliases (`app/Config/aliases.php`)
Aliases are **case-sensitive** (e.g. `'str' => \BlitzPHP\Utilities\String\Text::class` must be called as `str::startsWith(...)`).
Priority: `app/Config/aliases.php` > `{ns}/Config/aliases.php` > `App\Providers::aliases()` > `{ns}\Providers::aliases()`.

---

## 2. BlitzPHP Facades (`BlitzPHP\Facades\*`)

Facades extend `BlitzPHP\Facades\Facade` (`__callStatic()` delegating to `accessor()`).
**GOTCHA**: Facades **always** return a **shared** singleton instance and cannot accept custom constructor arguments — use `single_service(...)` or `service('httpclient', $url, false)` when you need an isolated instance.

| Facade (`BlitzPHP\Facades\*`) | Underlying Class | Service Key |
|---|---|---|
| `Builder` | `BlitzPHP\Database\Builder\BaseBuilder` | `builder` |
| `Cache` | `BlitzPHP\Cache\Cache` | `cache` |
| `Config` | `BlitzPHP\Config\Config` | `config` |
| `Container` | `BlitzPHP\Container\Container` | `container` |
| `Cookie` | `BlitzPHP\Session\Cookie\CookieManager` | `cookie` |
| `Crypt` | `BlitzPHP\Security\Encryption\Encryption` | `encrypter` |
| `Db` | `BlitzPHP\Database\Connection\BaseConnection` | `database` |
| `Event` | `BlitzPHP\Event\EventManager` | `event` |
| `Fs` | `BlitzPHP\Filesystem\Filesystem` | `fs` |
| `Http` | `BlitzPHP\HttpClient\Request` | `httpclient` |
| `Lang` | `BlitzPHP\Translator\Translate` | `translator` |
| `Log` | `BlitzPHP\Debug\Logger` | `logger` |
| `Mail` | `BlitzPHP\Mail\Mail` | `mail` |
| `Password` | `BlitzPHP\Schild\Authentication\Passwords` | `passwords` |
| `Redirect` | `BlitzPHP\Http\Redirection` | `redirection` |
| `Request` | `BlitzPHP\Http\Request` | `request` |
| `Response` | `BlitzPHP\Http\Response` | `response` |
| `Route` | `BlitzPHP\Router\RouteBuilder` | — |
| `Session` | `BlitzPHP\Session\Store` | `session` |
| `Storage` | `BlitzPHP\Filesystem\FilesystemManager` | `storage` |
| `Url` | `BlitzPHP\Http\UrlGenerator` | — |
| `Validator` | `BlitzPHP\Validation\Validator` | — |
| `View` | `BlitzPHP\View\View` | `viewer` |

---

## 3. Core Contracts (`blitz-php/contracts`)

Type-hint these interfaces in constructor injection or `definitions()`:
`LocatorInterface`, `CacheInterface`, `ContainerInterface`, `BuilderInterface`, `ConnectionInterface`, `ConnectionResolverInterface`, `ResultInterface`, `EventInterface`, `EventListenerInterface`, `EventManagerInterface`, `FilesystemInterface`, `ResponsableInterface`, `MailerInterface`, `AutoRouterInterface`, `RouteCollectionInterface`, `RouterInterface`, `EncrypterInterface`, `HasherInterface`, `CookieInterface`, `CookieManagerInterface`, `SessionInterface`, `Arrayable`, `Enumerable`, `Jsonable`, `RendererInterface`, `ViewDecoratorInterface`.
