# Middlewares & Security

## PSR-15 Middlewares
Middlewares implement `Psr\Http\Server\MiddlewareInterface`:
```php
public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
{
    $request = $request->withAttribute('tenant_id', $tenantId);
    return $handler->handle($request);
}
```
Extend `BlitzPHP\Middlewares\BaseMiddleware` when your middleware accepts route parameters (`'role:admin,editor'`), declaring `protected array $fillable = ['roles'];`.

## Registration (`app/Config/middlewares.php`)
- `'aliases'`: map short names (`'auth'`, `'api'`, `'cors'`) to middleware classes.
- `'groups'`: bundle middleware chains (`'api' => [...]`, `'web' => [...]`).
- `'globals'`: applied to every request (`'before'` / `'after'`).

## Built-in Security Middlewares
- `VerifyCsrfToken`, `Cors`, `Csp`, `EncryptCookies`, `ForceHTTPS`, `SecureHeaders`, `ThrottleRequests`, `ShareErrorsFromSession`.
