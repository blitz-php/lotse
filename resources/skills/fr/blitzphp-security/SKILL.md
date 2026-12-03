---
name: blitzphp-security
description: Bonnes pratiques de sécurité BlitzPHP — Chiffrement symétrique (OpenSSL/Sodium, key:generate), Hashage de mots de passe (Bcrypt/Argon2), protection CSRF (VerifyCsrfToken, csrf_token, XSRF-TOKEN), CORS (app/Config/cors.php + routes OPTIONS), Content Security Policy (Csp + nonces), EncryptCookies, SecureHeaders et ForceHTTPS. S'active sur "sécurité", "encrypter", "Crypt", "hashing", "CSRF", "CORS", "CSP", "EncryptCookies", "SecureHeaders" ou "ForceHTTPS".
version: 2.0.0
---

# Sécurité BlitzPHP — Chiffrement, Hashage, CSRF, CORS & En-têtes

BlitzPHP fournit des briques complètes de défense en profondeur couvrant l'OWASP Top 10 : chiffrement bidirectionnel (`OpenSSL` / `Sodium`), hashage (`Bcrypt` / `Argon2`), protection CSRF, CORS, nonces CSP, chiffrement des cookies, en-têtes HTTP de sécurité et HTTPS forcé.

> **Skills associés** : `blitzphp-schild` & `blitzphp-vollmacht` pour l'authentification/OAuth2, `blitzphp-api` pour les webhooks HMAC & le rate limiting, `blitzphp-core` pour les middlewares PSR-15 & `esc()`.

## Documents de référence

| Référence | Quand la lire |
|---|---|
| `references/encryption-and-hashing.md` | `service('encrypter')`, `OpenSSL` vs `Sodium` (`sodium_memzero` !), `key:generate`, `service('hashing')` (`Bcrypt`/`Argon2`) |
| `references/csrf-cors-headers.md` | `VerifyCsrfToken`, `app/Config/cors.php` + piège `OPTIONS`, nonces `Csp`, `EncryptCookies`, `SecureHeaders`, `ForceHTTPS` |

---

## Règles essentielles (avec justification)

1. **Déclarez toujours `Route::options('(:any)', ...)` avec le middleware `'cors'`** — un middleware de route ou global ne s'exécute pas si aucune route ne correspond au chemin `OPTIONS` du preflight !
2. **N'utilisez jamais le chiffrement réversible (`service('encrypter')`) pour stocker des mots de passe** — utilisez toujours le hashage unidirectionnel (`service('hashing')->make($plain)`) ou le service `Passwords` de Schild.
3. **N'affichez jamais de saisie utilisateur non échappée et ne concaténez jamais de SQL** — utilisez `esc($val)` dans les vues et le Query Builder / requêtes préparées (`?`) en base.
4. **Incluez les clés `'script-src' => []` et `'style-src' => []` dans le tableau `$policy` de `BlitzPHP\Middlewares\Csp`** lorsque `script_nonce` / `style_nonce` sont activés — sinon les nonces ne seront pas définis !
5. **Gardez `ENVIRONMENT=production` et `public/` comme `DocumentRoot` en production** — empêche l'affichage des traces Whoops, l'exposition de `.env` et l'accès direct à `storage/`.

---

## Aide-mémoire rapide

```php
// 1. Chiffrement symétrique
$ciphertext = service('encrypter')->encrypt('donnée sensible');
$plaintext  = service('encrypter')->decrypt($ciphertext); // lève EncryptionException si altéré

// 2. Hashage de mot de passe
$hash = service('hashing')->make($password);
$ok   = service('hashing')->check($password, $hash);
if ($ok && service('hashing')->needsRehash($hash)) {
    $hash = service('hashing')->make($password);
}

// 3. CSRF dans les vues natives
?>
<form method="post" action="/orders">
    <?= $this->csrf() // ou csrf_field() ?>
</form>
<?php
```

```bash
php klinge key:generate --show
```

---

## ❌ Anti-patterns

- ❌ Stocker des mots de passe avec `encrypter->encrypt()` ou `md5()`/`sha1()`.
- ❌ Activer le middleware `'cors'` sans ajouter `Route::options('(:any)', ...)` pour le preflight.
- ❌ Laisser `allowed_origins => ['*']` avec `supports_credentials => true`.
- ❌ Mettre de gros payloads chiffrés dans des cookies (Base64 + IV + HMAC OpenSSL dépasse vite la limite de 4 Ko).
- ❌ Utiliser le padding `SodiumHandler` (`block_size`) pour des mots de passe.
