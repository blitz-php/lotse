---
name: blitzphp-auth
description: Authentification et autorisation BlitzPHP avec Schild (session, tokens, HMAC, JWT, groupes, permissions), Vollmacht (OAuth2) et Parametres.
---

# Authentification BlitzPHP : Schild, Vollmacht & Parametres

## Schild (`blitz-php/schild`)
- Helpers : `auth(?string $alias = null)`, `user_id()`.
- Authentificateurs : `'session'`, `'tokens'`, `'hmac'`, `'jwt'`.
- **Critique** : `email` et `password_hash` résident dans `auth_identities` (`UserIdentity`, `type = 'email_password'`), PAS dans `users`. Utilisez `UserModel::newUserEntity($data)` ou `$user->saveEmailIdentity()`.
- **Critique** : les règles dans `app/Config/auth.php` DOIVENT être des tableaux (`['required', 'email']`).
- Routes : `auth()->routes($routes)` (`'except'` / `'only'`).
- Middlewares : `'auth'`, `'auth:session'`, `'auth:tokens'`, `'auth:hmac'`, `'auth:jwt'`, `'auth:chain'`, `'auth-rates'`, `'force-reset'`, `'group:admin'`, `'permission:posts.edit'`.

## Vollmacht OAuth2 (`blitz-php/vollmacht`)
- Trait User : `use BlitzPHP\Vollmacht\HasApiTokens;` (**PAS** `Traits\HasApiTokens`).
- Middleware de route : `'auth:vollmacht'` (**PAS** `'vollmacht:auth'`), plus `CheckToken` / `CheckTokenForAnyScope`.
- Commandes : `php klinge vollmacht:install` et `php klinge vollmacht:client --personal|--password|--client`.

## Parametres (`blitz-php/parametres`)
- Helper français : `parametre('fichier.cle')` (notation pointée obligatoire).
- **Piège** : `parametre('app.name')` lit ; `parametre('app.name', null)` **écrit** `null` ! Utilisez `service('parametres')->get('app.name', default: 'Blitz')` pour fournir une valeur par défaut.
