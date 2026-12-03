# Authentication & Authorization: Schild, Vollmacht & Parametres

## Schild (`blitz-php/schild`)
- Helpers: `auth(?string $alias = null)`, `user_id()`.
- Authenticators: `'session'`, `'tokens'`, `'hmac'`, `'jwt'`.
- **Important**: `email` and `password_hash` live in `auth_identities` (`UserIdentity`), NOT in `users`. Create users via `UserModel::newUserEntity($data)` or `$user->saveEmailIdentity()`.
- **Important**: Validation rules in `app/Config/auth.php` MUST be arrays (`['required', 'email']`), not pipe-separated strings.
- Routes: `auth()->routes($routes)`.
- Middlewares: `'auth'`, `'auth:session'`, `'auth:tokens'`, `'auth:hmac'`, `'auth:jwt'`, `'auth:chain'`, `'auth-rates'`, `'force-reset'`, `'group:admin'`, `'permission:users.manage'`.
- Commands: `schild:setup`, `schild:user`, `schild:hmac`, `schild:model`.

## Vollmacht OAuth2 (`blitz-php/vollmacht`)
- User trait: `use BlitzPHP\Vollmacht\HasApiTokens;` (**NOT** `Traits\HasApiTokens`).
- Route middleware: `'auth:vollmacht'` (**NOT** `'vollmacht:auth'`), plus `CheckToken` / `CheckTokenForAnyScope`.
- Setup: `php klinge vollmacht:install`, `php klinge vollmacht:client` (`--personal`, `--password`, `--client`, `--device`, `--public`).

## Parametres (`blitz-php/parametres`)
- Helper name is `parametre('file.key')` (French, NOT `setting()`), requiring dot notation.
- `parametre('app.foo', null)` writes `null`! For reads with a default fallback, call `service('parametres')->get('app.foo', default: 'bar')`.
