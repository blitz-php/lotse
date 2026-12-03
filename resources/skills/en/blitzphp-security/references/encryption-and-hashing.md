# Encryption (`encrypter`) & Hashing (`hashing`) Reference

## 1. Encryption (`app/Config/encryption.php`)

Generate an application key:
```bash
php klinge key:generate --prefix=hex2bin --length=32
```
Supports `hex2bin:<hex>` and `base64:<base64>` prefixes in `.env` (`encryption.key`).

### Drivers & Options
- **`OpenSSL`** (default): `cipher = 'AES-256-CTR'`, `digest = 'SHA512'`, `raw_data = true`, `encrypt_key_info`, `auth_key_info`. Uses HKDF to derive separate encryption and HMAC auth keys. Output is Base64 + IV + HMAC (beware 4KB cookie limit).
- **`Sodium`**: uses `libsodium` with `block_size` (default `16`, must be `> 0`) for `sodium_pad`/`sodium_unpad`.
  - **GOTCHA**: `SodiumHandler` calls `sodium_memzero()` after each encrypt/decrypt operation to scrub buffers from memory; re-initialize key/encrypter if reusing across sessions.

### Usage
```php
use BlitzPHP\Exceptions\EncryptionException;
use BlitzPHP\Security\Encryption\Encryption;

$encrypter = service('encrypter'); // or \BlitzPHP\Facades\Crypt

try {
    $cipher = $encrypter->encrypt($secretData);
    $plain  = $encrypter->decrypt($cipher);
} catch (EncryptionException $e) {
    // Handle invalid key or tampered MAC
}

// Generate a raw binary key programmatically (32 bytes = 256-bit)
$rawKey = Encryption::createKey(32);
```

---

## 2. Password Hashing (`app/Config/hashing.php`)

Drivers: `'bcrypt'` (default), `'argon'` (`Argon2i`), `'argon2id'` (`Argon2id`).

```php
$hashing = service('hashing');

// Hash
$hash = $hashing->make($plainPassword);
$hash = $hashing->make($plainPassword, ['rounds' => 12]); // Bcrypt
// Argon2 options: ['memory' => 1024, 'time' => 2, 'threads' => 2]

// Verify & rehash check
if ($hashing->check($plainPassword, $hash)) {
    if ($hashing->needsRehash($hash)) {
        $newHash = $hashing->make($plainPassword);
        // persist $newHash
    }
}
```
