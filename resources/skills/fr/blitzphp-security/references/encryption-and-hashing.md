# Référence Chiffrement (`encrypter`) & Hashage (`hashing`)

## 1. Chiffrement (`app/Config/encryption.php`)

Générer une clé applicative :
```bash
php klinge key:generate --prefix=hex2bin --length=32
```
Supporte les préfixes `hex2bin:<hex>` et `base64:<base64>` dans `.env` (`encryption.key`).

### Pilotes & Options
- **`OpenSSL`** (défaut) : `cipher = 'AES-256-CTR'`, `digest = 'SHA512'`, `raw_data = true`, `encrypt_key_info`, `auth_key_info`. Dérive les clés de chiffrement et d'authentification HMAC via HKDF. Attention à l'expansion de taille dans les cookies (< 4 Ko).
- **`Sodium`** : utilise `libsodium` avec `block_size` (défaut `16`, `> 0`) pour `sodium_pad`/`sodium_unpad`.
  - **PIÈGE** : `SodiumHandler` appelle `sodium_memzero()` après chaque chiffrement/déchiffrement pour effacer la mémoire ; réinitialisez si vous réutilisez entre sessions.

### Utilisation
```php
use BlitzPHP\Exceptions\EncryptionException;
use BlitzPHP\Security\Encryption\Encryption;

$encrypter = service('encrypter'); // ou \BlitzPHP\Facades\Crypt

try {
    $cipher = $encrypter->encrypt($secretData);
    $plain  = $encrypter->decrypt($cipher);
} catch (EncryptionException $e) {
    // Clé invalide ou MAC altéré
}

// Générer une clé binaire brute (32 octets = 256 bits)
$rawKey = Encryption::createKey(32);
```

---

## 2. Hashage de mots de passe (`app/Config/hashing.php`)

Pilotes : `'bcrypt'` (défaut), `'argon'` (`Argon2i`), `'argon2id'` (`Argon2id`).

```php
$hashing = service('hashing');

// Hacher
$hash = $hashing->make($plainPassword);
$hash = $hashing->make($plainPassword, ['rounds' => 12]); // Bcrypt
// Options Argon2 : ['memory' => 1024, 'time' => 2, 'threads' => 2]

// Vérifier & détecter si un re-hashage est nécessaire
if ($hashing->check($plainPassword, $hash)) {
    if ($hashing->needsRehash($hash)) {
        $newHash = $hashing->make($plainPassword);
        // sauvegarder $newHash
    }
}
```
