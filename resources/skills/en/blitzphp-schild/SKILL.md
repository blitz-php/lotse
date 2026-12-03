---
name: blitzphp-schild
description: Authentication and authorization with blitz-php/schild (adapted from CodeIgniter Shield for BlitzPHP + Wolke + Parametres) — auth(), user_id(), Result::isOK(), session/tokens/HMAC/JWT/chain authenticators, auth_identities vs users table, groups & permissions, middlewares, Email2FA/Activator, and Klinge schild:* commands. Activates on mentions of "Schild", "auth()", "auth_identities", "UserIdentity", "inGroup", "generateAccessToken", "auth:session", "auth:tokens", or "schild:".
version: 2.0.0
---

# BlitzPHP Schild — Authentication & Authorization Reference

**Schild** (*"shield"*) is BlitzPHP's official authentication and authorization package, directly adapted from **CodeIgniter 4 Shield** and powered by **Wolke ORM** and **Parametres**. It is **not Laravel Sanctum or Breeze**.

> **Related skills**: `blitzphp-vollmacht` for OAuth2 server (`auth:vollmacht`), `blitzphp-api` for token-authenticated APIs, `blitzphp-wolke` for custom `User` entities.

## Reference Documents

| Reference | When to read |
|---|---|
| `references/configuration-and-users.md` | `auth.php` array rules, `auth-groups.php`, `users` vs `auth_identities`, custom `User`/`UserModel` |
| `references/authenticators-and-middlewares.md` | `session`, `tokens`, `hmac`, `jwt`, `chain`, middlewares, Email2FA/Activator, magic links |

---

## Core Rules (With Reasons)

1. **`email` and `password_hash` live in `auth_identities`, NOT on the `users` table** — Schild supports multiple credential types (`email_password`, `access_token`, `hmac_sha256`). Always create users with `UserModel::newUserEntity($data)` or `$user->saveEmailIdentity()`, never raw `users` column inserts.
2. **Always check `$result->isOK()` on `auth()->attempt(...)` / `auth()->check(...)`** — they return `BlitzPHP\Schild\Result`, not a boolean!
3. **Validation rules in `app/Config/auth.php` MUST be arrays** (`['required', 'max:254', 'email']`), NEVER pipe strings (`'required|email'`).
4. **Order route middlewares as authentication BEFORE authorization** — e.g. `['auth:session', 'group:admin']` or `['auth:tokens', 'permission:orders.create']`.
5. **Capture `raw_token` immediately on `generateAccessToken()`** — Schild hashes tokens in `auth_identities` and never exposes the plaintext secret again.

---

## Quick Reference

```php
// Global helpers
auth()->loggedIn();                 // bool
auth()->user();                     // BlitzPHP\Schild\Entities\User|null
user_id();                          // int|string|null

// Specific authenticator
auth('session')->loggedIn();
auth('tokens')->user();

// Login attempt (returns Result, NOT bool!)
$result = auth()->attempt(['email' => $email, 'password' => $password]);
if (! $result->isOK()) {
    return $this->respondUnauthorized($result->reason());
}

// Groups & Permissions
$user = auth()->user();
$user->addGroup('editor');
$user->inGroup('admin', 'editor');  // true if in ANY listed group
$user->can('posts.publish');        // checks group matrix + direct permissions

// Routes (in app/Config/routes.php)
auth()->routes($routes);
// or exclude built-in registration:
auth()->routes($routes, ['except' => ['register']]);
```

---

## Database Tables

| Table | Purpose |
|---|---|
| `users` | Core user profile (`username`, `active`, `status`, `status_message`, `last_active`) |
| `auth_identities` | Credentials (`type`: `email_password`, `access_token`, `hmac_sha256`, `secret` = email or token name, `secret2` = password hash or hashed token) |
| `auth_logins` / `auth_token_logins` | Login & token audit logs |
| `auth_remember_tokens` | Persistent session remember tokens |
| `auth_groups_users` / `auth_permissions_users` | Role & direct permission pivots |

---

## CLI Commands
```bash
php klinge schild:setup                 # Interactive setup (configs + migrations)
php klinge schild:user create           # Create user interactively
php klinge schild:user addgroup         # Assign user to group
php klinge schild:model --with-entity   # Generate custom UserModel + User entity
php klinge schild:hmac encrypt          # Manage HMAC keys
```

---

## ❌ Anti-Patterns

- ❌ Inserting `email` or `password` directly into the `users` table (those columns do not exist there!).
- ❌ Treating `auth()->attempt([...])` as a boolean (`if (auth()->attempt(...))` is always truthy because `Result` is an object!).
- ❌ Writing pipe-delimited validation rules inside `app/Config/auth.php`.
- ❌ Hashing `$user->password` manually before assigning it (Schild's identity handler hashes automatically via `service('passwords')`).
- ❌ Putting `group:admin` before `auth:session` / `auth:tokens` on a route.
