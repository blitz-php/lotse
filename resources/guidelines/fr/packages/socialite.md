## Authentification Sociale (`blitz-php/socialite`)

- Utilisez `BlitzPHP\Socialite\Facades\Socialite` (ou `service('socialite')`).
- Fournisseurs intégrés : `github`, `facebook`, `google`, `linkedin`, `linkedin-openid`, `bitbucket`, `gitlab`, `twitter` (`twitter-oauth-2`), `x` (`x-oauth-2`), `slack`, `slack-openid`, `twitch`.
- Configuration dans `app/Config/socialite.php` (`client_id`, `client_secret`, `redirect`).
- Redirection : `return Socialite::driver('github')->redirect();` — Callback : `$user = Socialite::driver('github')->user();` (ou `->stateless()->user()` pour les APIs).
