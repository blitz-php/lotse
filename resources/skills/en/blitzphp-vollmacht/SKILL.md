---
name: blitzphp-vollmacht
description: OAuth2 Server in BlitzPHP via blitz-php/vollmacht (Laravel Passport adaptation on top of league/oauth2-server + Schild) — HasApiTokens, auth:vollmacht middleware, scopes, RSA keys, grants, and vollmacht:* Klinge commands. Activates on mentions of "Vollmacht", "OAuth2", "HasApiTokens", "auth:vollmacht", "tokensCan", "PersonalAccessToken", or "vollmacht:".
version: 2.0.0
---

# BlitzPHP Vollmacht — OAuth2 Server Reference

**Vollmacht** (*"power of attorney"*) is BlitzPHP's official **Laravel Passport**-inspired OAuth2 server built on `league/oauth2-server` and tightly integrated with **Schild**.

> **CRITICAL**: Do NOT trust stale README snippets! Always use the verified namespaces, middleware names, and CLI commands documented below.

> **Related skills**: `blitzphp-schild` for underlying user/auth setup, `blitzphp-api` for protected REST APIs.

## Reference Documents

| Reference | When to read |
|---|---|
| `references/grants-scopes-testing.md` | Authorization Code + PKCE, Personal Access Tokens, Client Credentials, scopes, `Vollmacht::actingAs()` |

---

## Core Rules (With Reasons)

1. **Trait namespace is `BlitzPHP\Vollmacht\HasApiTokens`** (NOT `BlitzPHP\Vollmacht\Traits\HasApiTokens`) — using the wrong namespace causes a fatal class-not-found error.
2. **Route middleware is `'auth:vollmacht'`** (NOT `'vollmacht:auth'`) — `Vollmacht\Config\Registrar::auth()` registers `'vollmacht'` as a Schild authenticator guard.
3. **Install with `php klinge vollmacht:install`** (NOT `vollmacht:publish`, which does not exist).
4. **Configure scopes and token lifetimes cleanly via `BlitzPHP\Vollmacht\Vollmacht`** in an `AbstractProvider::boot()` method or `app/Config/vollmacht.php`.

---

## Quick Setup & User Entity

```bash
php klinge vollmacht:install
# Runs: vollmacht:keys, publish --namespace BlitzPHP\Vollmacht, migrate, and creates personal access client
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

### Protecting Routes & Checking Scopes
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

## ❌ Anti-Patterns

- ❌ `use BlitzPHP\Vollmacht\Traits\HasApiTokens;` (wrong namespace — it is `BlitzPHP\Vollmacht\HasApiTokens`).
- ❌ `->middleware('vollmacht:auth')` (non-existent alias — use `'auth:vollmacht'`).
- ❌ Calling `php klinge vollmacht:publish` (use `php klinge vollmacht:install` or `php klinge publish --namespace BlitzPHP\\Vollmacht`).
- ❌ Committing generated RSA private/public keys (`oauth-private.key`, `oauth-public.key`) to Git.
