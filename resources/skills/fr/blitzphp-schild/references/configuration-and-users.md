# Configuration Schild, Entités User & Surcharges Parametres

## Fichiers de configuration (`app/Config/`)

Exécutez `php klinge config:publish --namespace="BlitzPHP\\Schild"` ou `php klinge schild:setup` pour publier :
- `auth.php` — authentificateurs (`session`, `tokens`, `hmac`, `jwt` optionnel), authentificateur par défaut, `valid_fields` (`['email']` ou `['email', 'username']`), `actions` (`EmailActivator`, `Email2FA`), `redirects`, `password_validators`, `user_provider`.
- `auth-groups.php` — `groups`, `default_group`, `permissions`, `matrix` (supporte les wildcards `'users.*'`).
- `auth-token.php` — `record_login_attempt`, `unused_token_lifetime`, `hmac_secret_key`.
- `auth-jwt.php` — `keys`, `default_claims`, `time_to_live`.

**Important** : Schild lit ses paramètres via `parametre('auth.*')` (`blitz-php/parametres`), ce qui permet de surcharger `app/Config/auth.php` dynamiquement à l'exécution.

### Règles de validation en tableau dans `auth.php`
```php
'username_validation_rules' => ['required', 'max:30', 'min:3', 'regex:/\A[a-zA-Z0-9\.]+\z/'],
'email_validation_rules'    => ['required', 'max:254', 'email'],
```
N'utilisez jamais de chaîne `'required|email'` dans `auth.php`.

## Créer & Mettre à jour un utilisateur proprement

```php
use BlitzPHP\Schild\Models\UserModel;

$users = model(UserModel::class);

// Recommandé : crée l'entité User + l'identité email_password
$user = $users->newUserEntity([
    'username' => 'jdoe',
    'email'    => 'jdoe@example.com',
    'password' => 'S3cure!Passw0rd',
]);
$users->save($user);

// Mettre à jour email/mot de passe sur un User existant
$user->fill(['username' => 'janedoe']);
$user->saveEmailIdentity([
    'email'    => 'jane@example.com',
    'password' => 'NewS3cure!Pass',
]);
```

## Étendre `User` & `UserModel`

```bash
php klinge schild:model --with-entity
```
Puis déclarez `'user_provider' => \App\Models\UserModel::class` dans `app/Config/auth.php`.

## Bannissement, Activation & Réinitialisation forcée

```php
$user->ban('Activité suspecte');
$user->isBanned();
$user->unBan();

$user->activate();
$user->isActivated();

$user->forcePasswordReset();
```
