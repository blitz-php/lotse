## Vollmacht OAuth2 Server (`blitz-php/vollmacht`)

- **User Trait**: Use `BlitzPHP\Vollmacht\HasApiTokens` on your User entity (**NOT** `BlitzPHP\Vollmacht\Traits\HasApiTokens`).
- **Route Middleware**: Protect OAuth2 API routes with `'auth:vollmacht'` (**NOT** `'vollmacht:auth'`), plus optional scope middlewares `CheckToken` / `CheckTokenForAnyScope`.
- **Static Config API**: Configure in provider/bootstrap via `BlitzPHP\Vollmacht\Vollmacht::tokensCan([...])`, `defaultScopes([...])`, `tokensExpireIn(...)`, `refreshTokensExpireIn(...)`, `enablePasswordGrant()`, `actingAs($user, $scopes)` (for tests).
- **Klinge Setup**: Run `php klinge vollmacht:install` (generates RSA keys via `vollmacht:keys`, publishes config, runs migrations, creates personal client) and `php klinge vollmacht:client` (`--personal`, `--password`, `--client`, `--device`, `--public`). Never call `vollmacht:publish` (does not exist).
