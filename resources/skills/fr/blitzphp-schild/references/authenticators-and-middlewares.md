# Authentificateurs Schild, Middlewares & Actions d'Auth

## Middlewares intégrés (`Config\Registrar::middlewares()`)

| Alias | Exemple d'usage | Rôle |
|---|---|---|
| `auth` | `'auth'` ou `'auth:session'` / `'auth:tokens'` / `'auth:hmac'` / `'auth:jwt'` / `'auth:chain'` | Exige l'authentification via le guard indiqué (ou `parametre('auth.default_authenticator')`) |
| `group` | `'group:admin,superadmin'` | Exige l'appartenance à AU MOINS UN des groupes |
| `permission` | `'permission:articles.edit'` | Exige la permission (via matrice de groupe ou directe) |
| `auth-rates` | `'auth-rates'` | Limite la fréquence des requêtes d'auth |
| `force-reset` | `'force-reset'` | Redirige/bloque si un changement de mot de passe est requis |

Les anciens alias (`session`, `tokens`, `hmac`, `chain`, `jwt`, `guest`) existent pour la rétrocompatibilité — privilégiez `auth:<guard>`.

## Access Tokens, HMAC & JWT

### Jetons d'accès API (`tokens`)
```php
// Générer un token (raw_token n'est disponible qu'à la création !)
$token = $user->generateAccessToken('mobile-app', ['articles.read', 'articles.write']);
$plaintext = $token->raw_token;

// Révoquer
$user->revokeAccessToken($plaintext);
$user->revokeAllAccessTokens();

// Vérifier un scope dans le contrôleur
if (! auth('tokens')->user()->can('articles.write')) {
    return $this->respondForbidden();
}
```

### JWT (`jwt`)
Activez `'jwt' => \BlitzPHP\Schild\Authentication\Authenticators\JWT::class` dans `app/Config/auth.php` (`firebase/php-jwt` requis) et générez des jetons via `service('jwtManager')->generateToken($user)`.

### Double client (`chain`)
`'auth:chain'` essaie `session` puis `tokens` — idéal pour les endpoints partagés entre SPA et mobile.

## Actions d'authentification & Magic Links

- **Activation par email** : `'register' => \BlitzPHP\Schild\Authentication\Actions\EmailActivator::class` dans `auth.php` `'actions'`.
- **2FA par email** : `'login' => \BlitzPHP\Schild\Authentication\Actions\Email2FA::class`.
- **Magic Links** : activez `'allow_magic_link_logins' => true` dans `auth.php`.
