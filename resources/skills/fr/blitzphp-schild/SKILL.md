---
name: blitzphp-schild
description: Authentification et autorisation avec blitz-php/schild (adapté de CodeIgniter Shield pour BlitzPHP + Wolke + Parametres) — auth(), user_id(), Result::isOK(), session/tokens/HMAC/JWT/chain, table auth_identities vs users, groupes & permissions, middlewares, Email2FA/Activator et commandes Klinge schild:*. S'active sur "Schild", "auth()", "auth_identities", "UserIdentity", "inGroup", "generateAccessToken", "auth:session", "auth:tokens" ou "schild:".
version: 2.0.0
---

# BlitzPHP Schild — Référence Authentification & Autorisation

**Schild** (*« bouclier »*) est le package officiel d'authentification et d'autorisation de BlitzPHP, adapté directement de **CodeIgniter 4 Shield** et propulsé par **Wolke ORM** et **Parametres**. Ce n'est **pas Laravel Sanctum ni Breeze**.

> **Skills associés** : `blitzphp-vollmacht` pour le serveur OAuth2 (`auth:vollmacht`), `blitzphp-api` pour les APIs protégées par token, `blitzphp-wolke` pour personnaliser l'entité `User`.

## Documents de référence

| Référence | Quand la lire |
|---|---|
| `references/configuration-and-users.md` | Règles en tableaux dans `auth.php`, `auth-groups.php`, `users` vs `auth_identities`, `User`/`UserModel` personnalisés |
| `references/authenticators-and-middlewares.md` | `session`, `tokens`, `hmac`, `jwt`, `chain`, middlewares, Email2FA/Activator, magic links |

---

## Règles essentielles (avec justification)

1. **`email` et `password_hash` vivent dans `auth_identities`, PAS dans `users`** — Schild gère plusieurs types d'identités (`email_password`, `access_token`, `hmac_sha256`). Créez toujours les utilisateurs via `UserModel::newUserEntity($data)` ou `$user->saveEmailIdentity()`.
2. **Vérifiez toujours `$result->isOK()` sur `auth()->attempt(...)` / `auth()->check(...)`** — ces méthodes retournent un objet `BlitzPHP\Schild\Result`, jamais un booléen !
3. **Les règles de validation dans `app/Config/auth.php` DOIVENT être des tableaux** (`['required', 'max:254', 'email']`), JAMAIS des chaînes avec `|` (`'required|email'`).
4. **Ordonnez les middlewares d'authentification AVANT ceux d'autorisation** — ex. `['auth:session', 'group:admin']` ou `['auth:tokens', 'permission:orders.create']`.
5. **Capturez `raw_token` immédiatement lors de `generateAccessToken()`** — Schild hache le secret avant stockage et ne le ré-affiche plus jamais.

---

## Aide-mémoire rapide

```php
// Helpers globaux
auth()->loggedIn();                 // bool
auth()->user();                     // BlitzPHP\Schild\Entities\User|null
user_id();                          // int|string|null

// Authentificateur explicite
auth('session')->loggedIn();
auth('tokens')->user();

// Tentative de connexion (retourne Result, PAS bool !)
$result = auth()->attempt(['email' => $email, 'password' => $password]);
if (! $result->isOK()) {
    return $this->respondUnauthorized($result->reason());
}

// Groupes & Permissions
$user = auth()->user();
$user->addGroup('editor');
$user->inGroup('admin', 'editor');  // true si dans AU MOINS UN groupe
$user->can('posts.publish');        // vérifie matrice de groupes + permissions directes

// Routes (dans app/Config/routes.php)
auth()->routes($routes);
// ou exclure l'inscription :
auth()->routes($routes, ['except' => ['register']]);
```

---

## Tables de base de données

| Table | Rôle |
|---|---|
| `users` | Profil utilisateur (`username`, `active`, `status`, `status_message`, `last_active`) |
| `auth_identities` | Identifiants (`type` : `email_password`, `access_token`, `hmac_sha256`, `secret` = email/nom token, `secret2` = hash) |
| `auth_logins` / `auth_token_logins` | Journaux des tentatives de connexion |
| `auth_remember_tokens` | Jetons « se souvenir de moi » |
| `auth_groups_users` / `auth_permissions_users` | Tables pivots des groupes et permissions directes |

---

## Commandes Klinge
```bash
php klinge schild:setup                 # Installation interactive (configs + migrations)
php klinge schild:user create           # Créer un utilisateur
php klinge schild:user addgroup         # Ajouter un utilisateur à un groupe
php klinge schild:model --with-entity   # Générer UserModel + entité User personnalisés
php klinge schild:hmac encrypt          # Gérer les clés HMAC
```

---

## ❌ Anti-patterns

- ❌ Insérer `email` ou `password` directement dans la table `users` (ces colonnes n'y existent pas !).
- ❌ Tester `if (auth()->attempt(...))` comme un booléen (toujours truthy car c'est un objet `Result`).
- ❌ Écrire des règles de validation avec `|` dans `app/Config/auth.php`.
- ❌ Hacher manuellement `$user->password` avant affectation (Schild hache automatiquement via `service('passwords')`).
- ❌ Placer `group:admin` avant `auth:session` / `auth:tokens` sur une route.
