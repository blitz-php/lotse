# Grants Vollmacht, Scopes, CLI & Tests

## Configurer les Scopes & Durées de vie (`Vollmacht`)

Dans `AbstractProvider::boot()` (ou `app/Config/vollmacht.php`) :
```php
use BlitzPHP\Vollmacht\Vollmacht;
use DateInterval;

Vollmacht::tokensCan([
    'orders:read'  => 'Lire les commandes client',
    'orders:write' => 'Créer et annuler des commandes',
]);
Vollmacht::defaultScopes(['orders:read']);
Vollmacht::tokensExpireIn(new DateInterval('P15D'));
Vollmacht::refreshTokensExpireIn(new DateInterval('P30D'));
Vollmacht::personalAccessTokensExpireIn(new DateInterval('P6M'));
```

## Personal Access Tokens & Introspection

```php
$tokenResult = $user->createToken('CLI Integration', ['orders:read']);
$accessToken = $tokenResult->accessToken;

if (auth('vollmacht')->user()->tokenCan('orders:write')) {
    // autorisé
}
```

## Créer des clients OAuth2 via Klinge

```bash
php klinge vollmacht:keys                           # Générer la paire de clés RSA-4096
php klinge vollmacht:client --personal              # Client Personal Access
php klinge vollmacht:client --password              # Client Password Grant
php klinge vollmacht:client --client                # Client Machine-to-Machine (Client Credentials)
php klinge vollmacht:client --device                # Client Device Authorization
php klinge vollmacht:client --public --redirect-uri="https://app.test/callback"  # Client SPA PKCE
php klinge vollmacht:purge                          # Purger les tokens expirés/révoqués
```

## Tests avec `Vollmacht::actingAs()`

```php
Vollmacht::actingAs(
    $user,
    ['orders:read', 'orders:write'],
);
```

## Particularité de configuration du Provider
Notez que `VollmachtProvider::setupConfiguration()` lit `parametre('vollmacht.enable')` pour `$registersRoutes`, alors que `Config/vollmacht.php` définit `routes.enable`. Appelez `Vollmacht::ignoreRoutes()` si vous déclarez vos propres routes OAuth.
