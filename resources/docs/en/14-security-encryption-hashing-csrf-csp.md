# Security, Encryption, Hashing, CSRF, CORS & CSP

## Two-Way Encryption (`service('encrypter')`, `BlitzPHP\Security\Encryption\Encryption`)
- Config (`app/Config/encryption.php`): `driver` (`'OpenSSL'` `AES-256-CTR` or `'Sodium'`), `digest` (`'SHA512'`), `block_size`, `key` (`hex2bin:` or `base64:`).
- Generate key: `php klinge key:generate --prefix=hex2bin --length=32 --show`.
- Methods: `encrypt(string $data)`, `decrypt(string $data)` (throws `EncryptionException`), `Encryption::createKey(?int $length)`.
- Gotcha: `SodiumHandler` calls `sodium_memzero()` after operations; OpenSSL output is larger than plaintext (beware 4KB cookie limit).

## Password Hashing (`service('hashing')`)
- Config (`app/Config/hashing.php`): `bcrypt`, `argon` (`Argon2i`), `argon2id`.
- Methods: `make($plain, $options)`, `check($plain, $hash)`, `needsRehash($hash)`.

## CSRF (`VerifyCsrfToken`)
- Protects `POST`, `PUT`, `PATCH`, `DELETE`. Exclude paths via `protected array $except = [...]` on `App\Middlewares\VerifyCsrfToken extends BlitzPHP\Middlewares\VerifyCsrfToken`.
- Helpers: `csrf_token()`, `csrf_field()`, `csrf_meta()`, `$this->csrf()`, `X-CSRF-TOKEN` header, `XSRF-TOKEN` cookie.

## CORS (`app/Config/cors.php` + `'cors'` Middleware)
- Config keys: `allowed_headers`, `allowed_methods`, `allowed_origins`, `allowed_origins_patterns`, `exposed_headers`, `max_age`, `supports_credentials`.
- Critical gotcha: register `Route::options('(:any)', ...)` because middlewares do not execute on unregistered routes.

## Security Middlewares
- `EncryptCookies` (`$except`), `Csp` (`paragonie/csp-builder` registered in `middlewares.php` `'build'`; `script_nonce` / `style_nonce` require `'script-src' => []` / `'style-src' => []` in `$policy`), `SecureHeaders` (`'secureheaders'`), `ForceHTTPS` (`app.force_global_secure_requests`).
