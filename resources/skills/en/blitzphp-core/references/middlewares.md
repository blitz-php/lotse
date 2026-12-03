# PSR-15 Middlewares Reference

Unlike CodeIgniter 4's `Filters`, BlitzPHP uses standard **PSR-15 `MiddlewareInterface`** classes configured in `app/Config/middlewares.php`.

## Writing a Middleware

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
            return response()->json(['message' => 'Missing tenant header.'], 400);
        }

        // Pass request context downstream safely via PSR-7 attributes
        $request = $request->withAttribute('tenant_id', $tenantId);

        return $handler->handle($request);
    }
}
```

## Parameterized Middlewares (`BlitzPHP\Middlewares\BaseMiddleware`)

When a middleware accepts route arguments (e.g. `'role:admin,manager'`), extend `BaseMiddleware` and list fillable keys:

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
        // ... verify user role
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
        'before' => ['cors'],
        'after'  => [\BlitzPHP\Middlewares\SecureHeaders::class],
    ],
];
```

Note: Packages register middleware aliases automatically via `Config\Registrar::middlewares()` (e.g. Schild registers `'auth'`, `'group'`, `'permission'`, `'auth-rates'`, `'force-reset'`).
