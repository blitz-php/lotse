# Référence CSRF, CORS, CSP & Middlewares de Sécurité

## 1. Protection CSRF (`VerifyCsrfToken`)

Protège les requêtes `POST`, `PUT`, `PATCH`, `DELETE` via le champ `_token`, l'en-tête `X-CSRF-TOKEN` ou le cookie chiffré `XSRF-TOKEN` (lu automatiquement par Axios via `X-XSRF-TOKEN`).

- Exclure des URIs (webhooks, APIs publiques) en étendant `BlitzPHP\Middlewares\VerifyCsrfToken` :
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
- Helpers : `$this->csrf()`, `csrf_token()`, `csrf_field()`, `csrf_meta()`, `session()->token()`.

---

## 2. CORS (`app/Config/cors.php` + Middleware `'cors'`)

Créez `app/Config/cors.php` :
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
**PIÈGE CRITIQUE** : Déclarez toujours une route `OPTIONS`, car les middlewares ne s'exécutent pas si aucune route ne correspond :
```php
Route::options('(:any)', static fn ($params, $request, $response) => $response->withType('application/json'));
```

---

## 3. Cookies chiffrés, CSP, En-têtes & ForceHTTPS

### Cookies chiffrés (`EncryptCookies`)
Étendez `BlitzPHP\Middlewares\EncryptCookies`, listez les exceptions dans `protected array $except = ['visible-cookie'];` et ajoutez `App\Middlewares\EncryptCookies::class` dans `'globals'` dans `app/Config/middlewares.php`.

### Content Security Policy (`BlitzPHP\Middlewares\Csp`)
Requiert `composer require paragonie/csp-builder`. Enregistrez via `'build'` dans `app/Config/middlewares.php` :
```php
'build' => static function (\BlitzPHP\Http\MiddlewareQueue $queue): void {
    $policy = [
        'default-src' => ['self' => true],
        'script-src'  => ['self' => true], // DOIT exister si script_nonce => true !
        'style-src'   => ['self' => true], // DOIT exister si style_nonce => true !
    ];
    $queue->add(new \BlitzPHP\Middlewares\Csp($policy, [
        'script_nonce' => true,
        'style_nonce'  => true,
    ]));
},
```
Récupérez les nonces générés via les attributs de requête `cspScriptNonce` et `cspStyleNonce`.

### SecureHeaders & ForceHTTPS
- `'secureheaders'` (`BlitzPHP\Middlewares\SecureHeaders`) ajoute `X-Content-Type-Options`, `X-Download-Options`, `X-Frame-Options`, `X-Permitted-Cross-Domain-Policies`, `Referrer-Policy`. Surchargez `$headers` et remappez `'aliases' => ['secureheaders' => App\Middlewares\SecureHeaders::class]` pour personnaliser.
- `BlitzPHP\Middlewares\ForceHTTPS` s'active globalement via `app.force_global_secure_requests => true` dans `app/Config/app.php` (redirige en HTTPS + ajoute HSTS) ou par contrôleur via `$this->forceHTTPS()`.
