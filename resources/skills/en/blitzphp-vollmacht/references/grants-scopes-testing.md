# Vollmacht Grants, Scopes, CLI & Testing Reference

## Configuring Scopes & Lifetimes (`Vollmacht`)

In an `AbstractProvider::boot()` (or `app/Config/vollmacht.php`):
```php
use BlitzPHP\Vollmacht\Vollmacht;
use DateInterval;

Vollmacht::tokensCan([
    'orders:read'  => 'Read customer orders',
    'orders:write' => 'Create and cancel orders',
]);
Vollmacht::defaultScopes(['orders:read']);
Vollmacht::tokensExpireIn(new DateInterval('P15D'));
Vollmacht::refreshTokensExpireIn(new DateInterval('P30D'));
Vollmacht::personalAccessTokensExpireIn(new DateInterval('P6M'));
```

## Personal Access Tokens & Token Introspection

```php
// Issue personal access token
$tokenResult = $user->createToken('CLI Integration', ['orders:read']);
$accessToken = $tokenResult->accessToken;

// Check scope on authenticated user
if (auth('vollmacht')->user()->tokenCan('orders:write')) {
    // allowed
}
```

## Creating OAuth2 Clients via Klinge

```bash
php klinge vollmacht:keys                           # Generate RSA-4096 keypair
php klinge vollmacht:client --personal              # Personal access client
php klinge vollmacht:client --password              # Password grant client
php klinge vollmacht:client --client                # Machine-to-machine client credentials
php klinge vollmacht:client --device                # Device authorization grant
php klinge vollmacht:client --public --redirect-uri="https://app.test/callback"  # PKCE SPA client
php klinge vollmacht:purge                          # Purge revoked & expired tokens
```

## Testing Authenticated Routes (`Vollmacht::actingAs()`)

```php
Vollmacht::actingAs(
    $user,
    ['orders:read', 'orders:write'],
);
```

## Provider Configuration Quirk
Note that `VollmachtProvider::setupConfiguration()` checks `parametre('vollmacht.enable')` for `$registersRoutes`, whereas `Config/vollmacht.php` also defines `routes.enable`. Set `Vollmacht::ignoreRoutes()` if you mount custom OAuth routes manually.
