# Middlewares & Sécurité

## Middlewares PSR-15
Les middlewares implémentent `Psr\Http\Server\MiddlewareInterface` :
```php
public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
{
    $request = $request->withAttribute('tenant_id', $tenantId);
    return $handler->handle($request);
}
```
Étendez `BlitzPHP\Middlewares\BaseMiddleware` pour accepter des paramètres de route (`'role:admin,editor'`), en déclarant `protected array $fillable = ['roles'];`.

## Enregistrement (`app/Config/middlewares.php`)
- `'aliases'` : associe un alias court (`'auth'`, `'api'`, `'cors'`) à une classe middleware.
- `'groups'` : regroupe des chaînes de middlewares (`'api' => [...]`, `'web' => [...]`).
- `'globals'` : exécutés à chaque requête (`'before'` / `'after'`).

## Middlewares de sécurité intégrés
- `VerifyCsrfToken`, `Cors`, `Csp`, `EncryptCookies`, `ForceHTTPS`, `SecureHeaders`, `ThrottleRequests`, `ShareErrorsFromSession`.
