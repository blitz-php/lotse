## Authentification & Autorisation Schild (`blitz-php/schild`)

- **Services & Helpers** : `auth(?string $alias = null): Auth`, `user_id(): int|string|null`, `service('auth')`, `service('passwords')`, `service('jwtManager')`.
- **Authentificateurs** : `'session'`, `'tokens'` (access tokens), `'hmac'` (HMAC-SHA256), `'jwt'` (`firebase/php-jwt` optionnel).
- **Règle critique `users` vs `auth_identities`** :
  - `email` et `password_hash` sont stockés dans `auth_identities` (`BlitzPHP\Schild\Entities\UserIdentity`, `type = 'email_password'`), **PAS** en colonnes dans `users` !
  - Créez les utilisateurs via `UserModel::newUserEntity($data)` ou `$user->saveEmailIdentity()`.
- **Règle critique `auth.php`** : les règles de validation dans `Config/auth.php` DOIVENT être des tableaux (`['required', 'max:254', 'email']`), pas des chaînes `|`.
- **Routes & Middlewares** :
  - Enregistrez les routes d'auth via `auth()->routes($routes)` (`'except'` / `'only'`).
  - Middlewares : `'auth'`, `'auth:session'`, `'auth:tokens'`, `'auth:hmac'`, `'auth:jwt'`, `'auth:chain'`, `'auth-rates'`, `'force-reset'`, `'group:admin'`, `'permission:users.edit'`.
- **Commandes Klinge** : `schild:setup`, `schild:user`, `schild:hmac`, `schild:model` (`--with-entity`).
