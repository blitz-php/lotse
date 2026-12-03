# CSRF, CORS, CSP & Security Middlewares Reference

## 1. CSRF Protection (`VerifyCsrfToken`)

Protects `POST`, `PUT`, `PATCH`, `DELETE` requests by validating `_token` POST field, `X-CSRF-TOKEN` header, or `XSRF-TOKEN` encrypted cookie (auto-used by Axios as `X-XSRF-TOKEN`).

- Exclude webhook or public endpoints by extending `BlitzPHP\Middlewares\VerifyCsrfToken`:
  ```php
  <?php

  declare(strict_types=1);

  namespace App\Middlewares;

  use BlitzPHP\Middlewares\VerifyCsrfToken as BaseVerifyCsrfToken;

  class VerifyCsrfToken extends BaseVerifyCsrfToken
  {
      protected array $except = [
          'api/*',
          'webhooks/stripe',
      ];
  }
  ```
- View & JS helpers: `$this->csrf()`, `csrf_token()`, `csrf_field()`, `csrf_meta()`, `session()->token()`.

---

## 2. CORS (`app/Config/cors.php` + `'cors'` Middleware)

Create `app/Config/cors.php`:
```php
return [
    'allowed_headers'          => ['*'],
    'allowed_methods'          => ['*'],
    'allowed_origins'          => ['https://app.example.com'],
    'allowed_origins_patterns' => [],
    'exposed_headers'          => [],
    'max_age'                  => 7200,
    'supports_credentials'     => true,
];
```
**CRITICAL GOTCHA**: Always define an `OPTIONS` route in your route file, because middlewares never execute if no route matches:
```php
Route::options('(:any)', static fn ($params, $request, $response) => $response->withType('application/json'));
```

---

## 3. Cookie Encryption, CSP, Security Headers & ForceHTTPS

### Encrypted Cookies (`EncryptCookies`)
Extend `BlitzPHP\Middlewares\EncryptCookies`, list unencrypted exceptions in `protected array $except = ['visible-cookie'];`, and add `App\Middlewares\EncryptCookies::class` to `'globals'` in `app/Config/middlewares.php`.

### Content Security Policy (`BlitzPHP\Middlewares\Csp`)
Requires `composer require paragonie/csp-builder`. Register via `'build'` in `app/Config/middlewares.php`:
```php
'build' => static function (\BlitzPHP\Http\MiddlewareQueue $queue): void {
    $policy = [
        'default-src' => ['self' => true],
        'script-src'  => ['self' => true], // MUST exist when script_nonce => true!
        'style-src'   => ['self' => true], // MUST exist when style_nonce => true!
    ];
    $queue->add(new \BlitzPHP\Middlewares\Csp($policy, [
        'script_nonce' => true,
        'style_nonce'  => true,
    ]));
},
```
Access generated nonces from request attributes `cspScriptNonce` and `cspStyleNonce`.

### Security Headers & ForceHTTPS
- `'secureheaders'` (`BlitzPHP\Middlewares\SecureHeaders`) adds `X-Content-Type-Options`, `X-Download-Options`, `X-Frame-Options`, `X-Permitted-Cross-Domain-Policies`, `Referrer-Policy`. Subclass and remap `'aliases' => ['secureheaders' => App\Middlewares\SecureHeaders::class]` to customize `$headers`.
- `BlitzPHP\Middlewares\ForceHTTPS` activates globally when `app.force_global_secure_requests => true` in `app/Config/app.php` (redirects to HTTPS + sets HSTS) or per-controller via `$this->forceHTTPS()`.
