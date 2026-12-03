# Schild Configuration, User Entities & Parametres Overrides

## Configuration Files (`app/Config/`)

Run `php klinge config:publish --namespace="BlitzPHP\\Schild"` or `php klinge schild:setup` to publish:
- `auth.php` — authenticators (`session`, `tokens`, `hmac`, optional `jwt`), default authenticator, `valid_fields` (`['email']` or `['email', 'username']`), `actions` (`EmailActivator`, `Email2FA`), `redirects`, `password_validators` (`CompositionValidator`, `NothingPersonalValidator`, `DictionaryValidator`, `PwnedValidator`), `user_provider`.
- `auth-groups.php` — `groups`, `default_group`, `permissions`, `matrix` (supports wildcards like `'users.*'`).
- `auth-token.php` — `record_login_attempt`, `unused_token_lifetime`, `hmac_secret_key`.
- `auth-jwt.php` — `keys`, `default_claims`, `time_to_live`.

**Important**: Schild reads settings via `parametre('auth.*')` (from `blitz-php/parametres`), meaning runtime settings stored via `parametre()` override `app/Config/auth.php` automatically.

### Array Validation Rules in `auth.php`
```php
'username_validation_rules' => ['required', 'max:30', 'min:3', 'regex:/\A[a-zA-Z0-9\.]+\z/'],
'email_validation_rules'    => ['required', 'max:254', 'email'],
```
Never use `'required|email'` pipe strings inside `auth.php`.

## Creating & Updating Users Safely

```php
use BlitzPHP\Schild\Models\UserModel;

$users = model(UserModel::class);

// Recommended: builds User entity + email_password identity cleanly
$user = $users->newUserEntity([
    'username' => 'jdoe',
    'email'    => 'jdoe@example.com',
    'password' => 'S3cure!Passw0rd',
]);
$users->save($user);

// Or update email/password on an existing User entity
$user->fill(['username' => 'janedoe']);
$user->saveEmailIdentity([
    'email'    => 'jane@example.com',
    'password' => 'NewS3cure!Pass',
]);
```

## Extending `User` & `UserModel`

Generate boilerplate with:
```bash
php klinge schild:model --with-entity
```
Then point `app/Config/auth.php` `'user_provider' => \App\Models\UserModel::class`.

## Banning, Activation & Force Reset

```php
$user->ban('Suspicious activity');
$user->isBanned();
$user->unBan();

$user->activate();
$user->isActivated();

$user->forcePasswordReset();
```
