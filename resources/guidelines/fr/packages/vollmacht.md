## Serveur OAuth2 Vollmacht (`blitz-php/vollmacht`)

- **Trait Utilisateur** : utilisez `BlitzPHP\Vollmacht\HasApiTokens` sur l'entité User (**PAS** `BlitzPHP\Vollmacht\Traits\HasApiTokens`).
- **Middleware de route** : protégez les routes API OAuth2 avec `'auth:vollmacht'` (**PAS** `'vollmacht:auth'`), plus `CheckToken` / `CheckTokenForAnyScope` si besoin.
- **API statique** : `BlitzPHP\Vollmacht\Vollmacht::tokensCan([...])`, `defaultScopes([...])`, `tokensExpireIn(...)`, `refreshTokensExpireIn(...)`, `enablePasswordGrant()`, `actingAs($user, $scopes)`.
- **Installation Klinge** : `php klinge vollmacht:install` (génère les clés RSA, publie la config, migre, crée le client personnel) et `php klinge vollmacht:client` (`--personal`, `--password`, `--client`, `--device`, `--public`). N'appelez jamais `vollmacht:publish` (inexistant).
