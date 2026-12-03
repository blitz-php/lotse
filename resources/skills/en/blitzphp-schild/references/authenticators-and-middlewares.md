# Schild Authenticators, Middlewares & Auth Actions

## Built-in Middlewares (`Config\Registrar::middlewares()`)

| Alias | Usage example | Purpose |
|---|---|---|
| `auth` | `'auth'` or `'auth:session'` / `'auth:tokens'` / `'auth:hmac'` / `'auth:jwt'` / `'auth:chain'` | Enforce authentication via specified guard (or `parametre('auth.default_authenticator')`) |
| `group` | `'group:admin,superadmin'` | Require membership in ANY listed group |
| `permission` | `'permission:articles.edit'` | Require listed permission (via group matrix or direct) |
| `auth-rates` | `'auth-rates'` | Rate-limit auth endpoints |
| `force-reset` | `'force-reset'` | Redirect/block users flagged for password reset |

Legacy aliases (`session`, `tokens`, `hmac`, `chain`, `jwt`, `guest`) exist for backward compatibility — prefer `auth:<guard>` in new code.

## Access Tokens, HMAC & JWT

### Personal / API Access Tokens (`tokens`)
```php
// Issue token (plaintext token is ONLY returned here!)
$token = $user->generateAccessToken('mobile-app', ['articles.read', 'articles.write']);
$plaintext = $token->raw_token;

// Revoke
$user->revokeAccessToken($plaintext);
$user->revokeAllAccessTokens();

// Check scope in controller
if (! auth('tokens')->user()->can('articles.write')) {
    return $this->respondForbidden();
}
```

### JWT (`jwt`)
Enable `'jwt' => \BlitzPHP\Schild\Authentication\Authenticators\JWT::class` in `app/Config/auth.php` (`firebase/php-jwt` required) and issue tokens with `service('jwtManager')->generateToken($user)`.

### Dual-Client (`chain`)
`'auth:chain'` checks `session` first, then `tokens` — ideal for endpoints shared by browser SPAs and mobile clients.

## Auth Actions & Magic Links

- **Email Activation**: set `'register' => \BlitzPHP\Schild\Authentication\Actions\EmailActivator::class` in `auth.php` `'actions'`.
- **Email 2FA**: set `'login' => \BlitzPHP\Schild\Authentication\Actions\Email2FA::class`.
- **Magic Links**: enabled via `auth.php` `'allow_magic_link_logins' => true` (routes `/login/magic-link` and `/login/verify-magic-link`).
