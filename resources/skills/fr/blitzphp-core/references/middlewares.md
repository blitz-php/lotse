# Référence Middlewares PSR-15

Contrairement aux *Filters* de CodeIgniter 4, BlitzPHP utilise des middlewares **PSR-15 `MiddlewareInterface`** déclarés dans `app/Config/middlewares.php`.

## Créer un Middleware

```php
<?php

declare(strict_types=1);

namespace App\Middlewares;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;

class TenantContextMiddleware implements MiddlewareInterface
{
    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        $tenantId = $request->getHeaderLine('X-Tenant-ID');
        if ($tenantId === '') {
            return response()->json(['message' => 'En-tête X-Tenant-ID manquant.'], 400);
        }

        // Transmission propre du contexte via les attributs PSR-7
        $request = $request->withAttribute('tenant_id', $tenantId);

        return $handler->handle($request);
    }
}
```

## Middlewares paramétrés (`BlitzPHP\Middlewares\BaseMiddleware`)

Pour accepter des arguments de route (`'role:admin,manager'`), étendez `BaseMiddleware` :

```php
<?php

declare(strict_types=1);

namespace App\Middlewares;

use BlitzPHP\Middlewares\BaseMiddleware;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

class RequireRoleMiddleware extends BaseMiddleware
{
    protected array $fillable = ['roles'];

    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        $allowedRoles = $this->has('roles') ? explode(',', (string) $this->roles) : [];
        // ... vérification du rôle
        return $handler->handle($request);
    }
}
```

## Configuration (`app/Config/middlewares.php`)

```php
return [
    'aliases' => [
        'csrf'     => \BlitzPHP\Middlewares\VerifyCsrfToken::class,
        'cors'     => \BlitzPHP\Middlewares\Cors::class,
        'throttle' => \BlitzPHP\Middlewares\ThrottleRequests::class,
        'tenant'   => \App\Middlewares\TenantContextMiddleware::class,
        'role'     => \App\Middlewares\RequireRoleMiddleware::class,
    ],
    'groups' => [
        'web' => ['csrf', \BlitzPHP\Middlewares\ShareErrorsFromSession::class],
        'api' => ['cors', 'throttle:60,1'],
    ],
    'globals' => [
        \BlitzPHP\Middlewares\SecureHeaders::class,
    ],
];
```

Les packages déclarent leurs propres alias automatiquement via `Config\Registrar::middlewares()` (ex. Schild déclare `'auth'`, `'group'`, `'permission'`, `'auth-rates'`, `'force-reset'`).
