---
name: blitzphp-auth
description: Authentication and authorization in BlitzPHP with Schild (session, tokens, HMAC, JWT, groups, permissions), Vollmacht (OAuth2), and Parametres.
---

# BlitzPHP Auth: Schild, Vollmacht & Parametres

## Schild (`blitz-php/schild`)
- Helpers: `auth(?string $alias = null)`, `user_id()`.
- Authenticators: `'session'`, `'tokens'`, `'hmac'`, `'jwt'`.
- **Critical**: `email` and `password_hash` live in `auth_identities` (`UserIdentity` with `type = 'email_password'`), NOT on the `users` table. Always create users via `UserModel::newUserEntity($data)` or `$user->saveEmailIdentity()`.
- **Critical**: validation rules in `app/Config/auth.php` MUST be arrays (`['required', 'email']`), not pipe strings.
- Register auth routes via `auth()->routes($routes)` (supports `'except'` / `'only'`).
- Route middlewares: `'auth'`, `'auth:session'`, `'auth:tokens'`, `'auth:hmac'`, `'auth:jwt'`, `'auth:chain'`, `'auth-rates'`, `'force-reset'`, `'group:admin'`, `'permission:posts.edit'`.
- CLI: `php klinge schild:setup`, `schild:user`, `schild:model --with-entity`.

## Vollmacht OAuth2 (`blitz-php/vollmacht`)
- User trait: `use BlitzPHP\Vollmacht\HasApiTokens;` (**NOT** `Traits\HasApiTokens`).
- Route middleware: `'auth:vollmacht'` (**NOT** `'vollmacht:auth'`), plus `CheckToken` / `CheckTokenForAnyScope`.
- Setup CLI: `php klinge vollmacht:install` and `php klinge vollmacht:client --personal|--password|--client`.

## Parametres (`blitz-php/parametres`)
- Helper is French: `parametre('file.key')`. Dot notation is mandatory!
- **Read vs write trap**: `parametre('app.name')` reads; `parametre('app.name', null)` **writes** `null`! Use `service('parametres')->get('app.name', default: 'Blitz')` for safe default fallback.
