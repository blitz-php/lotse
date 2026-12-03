# Référence Conteneur, Providers, Facades & Contrats

## 1. Conteneur PHP-DI & Providers (`BlitzPHP\Container\*`)

BlitzPHP utilise **PHP-DI** avec autowiring constructeur, `#[Inject]` et conformité PSR-11 (`Psr\Container\ContainerInterface`).

### Service Providers (`app/Providers/` ou `{namespace}/Providers/`)
Les providers étendent `BlitzPHP\Container\AbstractProvider` et sont auto-découverts dans tous les namespaces PSR-4 enregistrés :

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
     * Recommandé en production : les définitions statiques restent compatibles avec la compilation PHP-DI.
     */
    public static function definitions(): array
    {
        return [
            PaymentGatewayInterface::class => \DI\autowire(StripeGateway::class),
        ];
    }

    /**
     * Liaisons dynamiques (ATTENTION : appeler set()/add() ici désactive la compilation PHP-DI).
     */
    public function register(): void
    {
        // Privilégiez definitions() autant que possible
    }

    public static function aliases(): array
    {
        return [];
    }
}
```

### API du Conteneur (`service('container')` ou `BlitzPHP\Facades\Container`)
- `container()->get($id)` — résolution PSR-11 partagée.
- `container()->make(string $class, array $params = [])` — crée une nouvelle instance avec paramètres.
- `container()->call(callable $fn)` — appelle un callable avec injection automatique.
- `container()->injectOn(object $instance)` — injection par propriétés/setters (`#[Inject]`) sur une instance déjà créée.
- `container()->bound($id): bool`, `set($key, $val)`, `add($abstract, $concrete)`, `addIf($abstract, $concrete)`.

**Priorité de liaison (du plus faible au plus fort)** : Autowiring -> Attributs PHP (`#[Inject]`) -> `definitions()` (`App` > BlitzPHP > Composer) -> `$container->set()`/`add()`.

### Alias de classes (`app/Config/aliases.php`)
Les alias sont **sensibles à la casse** (ex. `'str' => \BlitzPHP\Utilities\String\Text::class` impose `str::startsWith(...)`).
Priorité : `app/Config/aliases.php` > `{ns}/Config/aliases.php` > `App\Providers::aliases()` > `{ns}\Providers::aliases()`.

---

## 2. Facades BlitzPHP (`BlitzPHP\Facades\*`)

Les facades étendent `BlitzPHP\Facades\Facade` (`__callStatic()` vers `accessor()`).
**PIÈGE** : Une Facade retourne **toujours** une instance **partagée** (singleton) et ne prend pas de configuration personnalisée à l'appel — utilisez `single_service(...)` ou `service('httpclient', $url, false)` pour obtenir une instance isolée.

| Facade (`BlitzPHP\Facades\*`) | Classe sous-jacente | Clé de service |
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

## 3. Contrats officiels (`blitz-php/contracts`)

Type-hintez ces interfaces pour l'injection par constructeur ou dans `definitions()` :
`LocatorInterface`, `CacheInterface`, `ContainerInterface`, `BuilderInterface`, `ConnectionInterface`, `ConnectionResolverInterface`, `ResultInterface`, `EventInterface`, `EventListenerInterface`, `EventManagerInterface`, `FilesystemInterface`, `ResponsableInterface`, `MailerInterface`, `AutoRouterInterface`, `RouteCollectionInterface`, `RouterInterface`, `EncrypterInterface`, `HasherInterface`, `CookieInterface`, `CookieManagerInterface`, `SessionInterface`, `Arrayable`, `Enumerable`, `Jsonable`, `RendererInterface`, `ViewDecoratorInterface`.
