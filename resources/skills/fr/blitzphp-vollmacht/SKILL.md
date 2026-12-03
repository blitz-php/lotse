---
name: blitzphp-vollmacht
description: Serveur OAuth2 dans BlitzPHP via blitz-php/vollmacht (adaptation de Laravel Passport sur league/oauth2-server + Schild) — HasApiTokens, middleware auth:vollmacht, scopes, clés RSA, grants et commandes Klinge vollmacht:*. S'active sur "Vollmacht", "OAuth2", "HasApiTokens", "auth:vollmacht", "tokensCan", "PersonalAccessToken" ou "vollmacht:".
version: 2.0.0
---

# BlitzPHP Vollmacht — Référence Serveur OAuth2

**Vollmacht** (*« procuration »*) est le serveur OAuth2 officiel de BlitzPHP inspiré de **Laravel Passport**, construit sur `league/oauth2-server` et intégré à **Schild**.

> **CRITIQUE** : Ne suivez pas aveuglément d'anciens extraits de README ! Utilisez exclusivement les namespaces, noms de middlewares et commandes vérifiés ci-dessous.

> **Skills associés** : `blitzphp-schild` pour l'authentification sous-jacente, `blitzphp-api` pour les APIs REST protégées.

## Documents de référence

| Référence | Quand la lire |
|---|---|
| `references/grants-scopes-testing.md` | Authorization Code + PKCE, Personal Access Tokens, Client Credentials, scopes, `Vollmacht::actingAs()` |

---

## Règles essentielles (avec justification)

1. **Le namespace exact du trait est `BlitzPHP\Vollmacht\HasApiTokens`** (PAS `BlitzPHP\Vollmacht\Traits\HasApiTokens`) — le mauvais namespace déclenche une erreur fatale.
2. **Le middleware de route est `'auth:vollmacht'`** (PAS `'vollmacht:auth'`) — `Vollmacht\Config\Registrar::auth()` enregistre `'vollmacht'` comme guard Schild.
3. **Installez avec `php klinge vollmacht:install`** (PAS `vollmacht:publish`, qui n'existe pas).
4. **Configurez scopes et durées de vie via `BlitzPHP\Vollmacht\Vollmacht`** dans `AbstractProvider::boot()` ou `app/Config/vollmacht.php`.

---

## Installation & Entité User

```bash
php klinge vollmacht:install
# Exécute : vollmacht:keys, publish --namespace BlitzPHP\Vollmacht, migrate et crée le client personal access
```

```php
<?php

declare(strict_types=1);

namespace App\Entities;

use BlitzPHP\Schild\Entities\User as SchildUser;
use BlitzPHP\Vollmacht\Contracts\OAuthenticatable;
use BlitzPHP\Vollmacht\HasApiTokens;

class User extends SchildUser implements OAuthenticatable
{
    use HasApiTokens;
}
```

### Protéger des routes & vérifier les scopes
```php
use BlitzPHP\Facades\Route;
use BlitzPHP\Vollmacht\Middlewares\CheckToken;
use BlitzPHP\Vollmacht\Middlewares\CheckTokenForAnyScope;

Route::prefix('api')->middleware('auth:vollmacht')->group(function (): void {
    Route::get('me', 'AccountController::me');

    Route::post('orders', 'OrdersController::create')
        ->middleware(CheckToken::using('orders:write'));

    Route::get('orders', 'OrdersController::index')
        ->middleware(CheckTokenForAnyScope::using(['orders:read', 'orders:write']));
});
```

---

## ❌ Anti-patterns

- ❌ `use BlitzPHP\Vollmacht\Traits\HasApiTokens;` (faux namespace — c'est `BlitzPHP\Vollmacht\HasApiTokens`).
- ❌ `->middleware('vollmacht:auth')` (alias inexistant — utilisez `'auth:vollmacht'`).
- ❌ Appeler `php klinge vollmacht:publish` (utilisez `php klinge vollmacht:install` ou `php klinge publish --namespace BlitzPHP\\Vollmacht`).
- ❌ Commiter les clés RSA privées/publiques (`oauth-private.key`, `oauth-public.key`) dans Git.
