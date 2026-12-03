## Schild Auth & Authorization (`blitz-php/schild`)

- **Services & Helpers**: `auth(?string $alias = null): Auth`, `user_id(): int|string|null`, `service('auth')`, `service('passwords')`, `service('jwtManager')`.
- **Authenticators**: `'session'`, `'tokens'` (access tokens), `'hmac'` (HMAC-SHA256), `'jwt'` (optional `firebase/php-jwt`).
- **Critical `users` vs `auth_identities` rule**:
  - `email` and `password_hash` are stored in `auth_identities` (`BlitzPHP\Schild\Entities\UserIdentity` with `type = 'email_password'`), **NOT** as columns on the `users` table!
  - Create users via `UserModel::newUserEntity($data)` or `$user->saveEmailIdentity()` — never insert `email`/`password_hash` directly into `users`.
- **Critical `auth.php` validation rule**: Validation rules inside `Config/auth.php` MUST be arrays (e.g. `['required', 'max:254', 'email']`), NOT pipe strings.
- **Routes & Middlewares**:
  - Register built-in auth routes via `auth()->routes($routes)` (supports `'except'` / `'only'`).
  - Route middlewares: `'auth'`, `'auth:session'`, `'auth:tokens'`, `'auth:hmac'`, `'auth:jwt'`, `'auth:chain'`, `'auth-rates'`, `'force-reset'`, `'group:admin'`, `'permission:users.edit'`.
- **Config overrides**: Schild reads settings via `parametre('auth.*')` (backed by `blitz-php/parametres`).
- **Klinge commands**: `schild:setup`, `schild:user` (`create|activate|deactivate|addgroup|...`), `schild:hmac`, `schild:model` (`--with-entity`).
