# Authentification & Autorisation : Schild, Vollmacht & Parametres

## Schild (`blitz-php/schild`)
- Helpers : `auth(?string $alias = null)`, `user_id()`.
- Authentificateurs : `'session'`, `'tokens'`, `'hmac'`, `'jwt'`.
- **Important** : `email` et `password_hash` sont dans `auth_identities` (`UserIdentity`), PAS dans `users`. Utilisez `UserModel::newUserEntity($data)` ou `$user->saveEmailIdentity()`.
- **Important** : les règles de validation dans `app/Config/auth.php` DOIVENT être des tableaux (`['required', 'email']`), jamais des chaînes `|`.
- Routes : `auth()->routes($routes)`.
- Middlewares : `'auth'`, `'auth:session'`, `'auth:tokens'`, `'auth:hmac'`, `'auth:jwt'`, `'auth:chain'`, `'auth-rates'`, `'force-reset'`, `'group:admin'`, `'permission:users.manage'`.
- Commandes : `schild:setup`, `schild:user`, `schild:hmac`, `schild:model`.

## Vollmacht OAuth2 (`blitz-php/vollmacht`)
- Trait User : `use BlitzPHP\Vollmacht\HasApiTokens;` (**PAS** `Traits\HasApiTokens`).
- Middleware de route : `'auth:vollmacht'` (**PAS** `'vollmacht:auth'`), plus `CheckToken` / `CheckTokenForAnyScope`.
- Commandes : `php klinge vollmacht:install`, `php klinge vollmacht:client` (`--personal`, `--password`, `--client`, `--device`, `--public`).

## Parametres (`blitz-php/parametres`)
- Le helper se nomme `parametre('fichier.cle')` (notation pointée obligatoire).
- `parametre('app.foo', null)` écrit `null` ! Pour lire avec valeur par défaut : `service('parametres')->get('app.foo', default: 'bar')`.
