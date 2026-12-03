## Socialite (`blitz-php/socialite`)

- Use `BlitzPHP\Socialite\Facades\Socialite` (or `service('socialite')`).
- Built-in OAuth providers: `github`, `facebook`, `google`, `linkedin`, `linkedin-openid`, `bitbucket`, `gitlab`, `twitter` (`twitter-oauth-2`), `x` (`x-oauth-2`), `slack`, `slack-openid`, `twitch`.
- Configure credentials in `app/Config/socialite.php` (`client_id`, `client_secret`, `redirect`).
- Usage:
  - Redirect: `return Socialite::driver('github')->redirect();`
  - Callback: `$user = Socialite::driver('github')->user();` (use `->stateless()->user()` for stateless APIs).
