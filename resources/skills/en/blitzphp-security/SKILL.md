---
name: blitzphp-security
description: Comprehensive security practices in BlitzPHP — two-way Encryption (OpenSSL/Sodium, key:generate), password Hashing (Bcrypt/Argon2), CSRF protection (VerifyCsrfToken, csrf_token, XSRF-TOKEN), CORS (app/Config/cors.php + OPTIONS routes), Content Security Policy (Csp + nonces), EncryptCookies, SecureHeaders, and ForceHTTPS. Activates on mentions of "security", "encrypter", "Crypt", "hashing", "CSRF", "CORS", "CSP", "EncryptCookies", "SecureHeaders", or "ForceHTTPS".
version: 2.0.0
---

# BlitzPHP Security — Encryption, Hashing, CSRF, CORS & Headers

BlitzPHP provides defense-in-depth primitives covering OWASP Top 10: two-way encryption (`OpenSSL` / `Sodium`), password hashing (`Bcrypt` / `Argon2`), CSRF protection, CORS, CSP nonces, encrypted cookies, security headers, and forced HTTPS.

> **Related skills**: `blitzphp-schild` & `blitzphp-vollmacht` for authentication/OAuth2, `blitzphp-api` for HMAC webhooks & rate limiting, `blitzphp-core` for PSR-15 middlewares & `esc()`.

## Reference Documents

| Reference | When to read |
|---|---|
| `references/encryption-and-hashing.md` | `service('encrypter')`, `OpenSSL` vs `Sodium` (`sodium_memzero`!), `key:generate`, `service('hashing')` (`Bcrypt`/`Argon2`) |
| `references/csrf-cors-headers.md` | `VerifyCsrfToken`, `app/Config/cors.php` + `OPTIONS` gotcha, `Csp` nonces, `EncryptCookies`, `SecureHeaders`, `ForceHTTPS` |

---

## Core Rules (With Reasons)

1. **Always register `Route::options('(:any)', ...)` when using `'cors'` middleware** — route/controller middlewares do not execute if no route matches the preflight `OPTIONS` URI!
2. **Never use two-way encryption (`service('encrypter')`) for passwords** — always use one-way hashing (`service('hashing')->make($plain)`) or Schild's `Passwords` service.
3. **Never echo raw user input in views or build raw SQL strings** — use `esc($val)` in HTML/JS/attributes and Query Builder / parameter bindings (`?`) in SQL.
4. **Include `'script-src' => []` and `'style-src' => []` keys in your CSP `$policy` array** when enabling `'script_nonce' => true` / `'style_nonce' => true` on `BlitzPHP\Middlewares\Csp` — otherwise nonces will not be defined!
5. **Keep `ENVIRONMENT=production` and `public/` as DocumentRoot in production** — prevents Whoops stack traces, `.env` exposure, and `storage/` access.

---

## Quick Reference

```php
// 1. Two-way Encryption
$ciphertext = service('encrypter')->encrypt('sensitive payload');
$plaintext  = service('encrypter')->decrypt($ciphertext); // throws EncryptionException on tampering

// 2. Password Hashing
$hash = service('hashing')->make($password);
$ok   = service('hashing')->check($password, $hash);
if ($ok && service('hashing')->needsRehash($hash)) {
    $hash = service('hashing')->make($password);
}

// 3. CSRF in Native Views
?>
<form method="post" action="/orders">
    <?= $this->csrf() // or csrf_field() ?>
</form>
<?php
```

```bash
php klinge key:generate --show
```

---

## ❌ Anti-Patterns

- ❌ Storing raw passwords with `encrypter->encrypt()` or `md5()`/`sha1()`.
- ❌ Turning on `'cors'` middleware without adding `Route::options('(:any)', ...)` for preflight requests.
- ❌ Leaving `allowed_origins => ['*']` together with `supports_credentials => true`.
- ❌ Storing huge encrypted payloads in cookies (OpenSSL Base64 + IV + HMAC expands size past the 4KB browser cookie limit).
- ❌ Padding passwords with `SodiumHandler` (`block_size` is for ciphertext length hiding, never passwords).
