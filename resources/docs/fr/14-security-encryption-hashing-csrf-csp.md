# Sécurité, Chiffrement, Hashage, CSRF, CORS & CSP

## Chiffrement bidirectionnel (`service('encrypter')`, `BlitzPHP\Security\Encryption\Encryption`)
- Config (`app/Config/encryption.php`) : `driver` (`'OpenSSL'` `AES-256-CTR` ou `'Sodium'`), `digest` (`'SHA512'`), `block_size`, `key` (`hex2bin:` ou `base64:`).
- Générer la clé : `php klinge key:generate --prefix=hex2bin --length=32 --show`.
- Méthodes : `encrypt(string $data)`, `decrypt(string $data)` (lève `EncryptionException`), `Encryption::createKey(?int $length)`.
- Piège : `SodiumHandler` appelle `sodium_memzero()` après les opérations ; OpenSSL allonge la taille (attention à la limite de 4 Ko des cookies).

## Hashage (`service('hashing')`)
- Config (`app/Config/hashing.php`) : `bcrypt`, `argon` (`Argon2i`), `argon2id`.
- Méthodes : `make($plain, $options)`, `check($plain, $hash)`, `needsRehash($hash)`.

## CSRF (`VerifyCsrfToken`)
- Protège `POST`, `PUT`, `PATCH`, `DELETE`. Excluez des routes via `protected array $except = [...]` sur `App\Middlewares\VerifyCsrfToken extends BlitzPHP\Middlewares\VerifyCsrfToken`.
- Helpers : `csrf_token()`, `csrf_field()`, `csrf_meta()`, `$this->csrf()`, en-tête `X-CSRF-TOKEN`, cookie `XSRF-TOKEN`.

## CORS (`app/Config/cors.php` + Middleware `'cors'`)
- Clés : `allowed_headers`, `allowed_methods`, `allowed_origins`, `allowed_origins_patterns`, `exposed_headers`, `max_age`, `supports_credentials`.
- Piège critique : déclarez toujours `Route::options('(:any)', ...)` car les middlewares ne s'exécutent pas sur les routes inexistantes.

## Middlewares de sécurité
- `EncryptCookies` (`$except`), `Csp` (`paragonie/csp-builder` déclaré dans `middlewares.php` `'build'` ; `script_nonce` / `style_nonce` exigent les clés `'script-src' => []` / `'style-src' => []` dans `$policy`), `SecureHeaders` (`'secureheaders'`), `ForceHTTPS` (`app.force_global_secure_requests`).
