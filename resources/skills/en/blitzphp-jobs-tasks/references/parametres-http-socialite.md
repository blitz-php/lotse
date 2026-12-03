# Parametres, HTTP Client & Socialite Reference

## 1. Parametres (`blitz-php/parametres`)

Persistent settings with automatic fallback to `config($file)`:
- **Handlers** (`app/Config/parametres.php`): `FileHandler` (default), `JsonHandler`, `DatabaseHandler`, `ArrayHandler`.
- **Mandatory dot notation**: `'file.key'` (at least one dot, otherwise `InvalidArgumentException`).
- **Read vs Write semantics**:
  ```php
  // Read (1 arg) — falls back to config('app.site_name') if not persisted
  $name = parametre('app.site_name');

  // Read with custom default fallback
  $name = service('parametres')->get('app.site_name', default: 'My App');

  // Write (2 args — even if 2nd arg is null!)
  parametre('app.site_name', 'SimplePay');
  ```
- Clear cached settings: `php klinge parametres:clear --yes`.

## 2. HTTP Client (`blitz-php/http-client`)

Fluent Guzzle wrapper (`BlitzPHP\HttpClient\Request` & `Response`):
```php
// ALWAYS pass $shared = false when working with distinct APIs
$client = service('httpclient', 'https://api.github.com', false);

$response = $client
    ->withHeaders(['Accept' => 'application/vnd.github+json'])
    ->withToken($token)
    ->timeout(10)
    ->retry(3, 250)
    ->get('/repos/blitz-php/framework');

if ($response->failed()) {
    // Inspect $response->status(), $response->body(), or $response->throw()
}

$data = $response->json(); // or ->object(), ->collect()
```
- Defaults to `asJson()` (`Content-Type: application/json`) and `http_errors => false`.
- Supports `asForm()`, `asMultipart()`, `attach()`, `withBasicAuth()`, `async()`.

## 3. Socialite (`blitz-php/socialite`)

OAuth2 / social login using `BlitzPHP\Socialite\Facades\Socialite`:
- Configure providers in `app/Config/socialite.php` (`client_id`, `client_secret`, `redirect`, optional `scopes`).
- Built-in drivers: `github`, `facebook`, `google`, `linkedin`, `linkedin-openid`, `bitbucket`, `gitlab`, `twitter` (`twitter-oauth-2`), `x` (`x-oauth-2`), `slack`, `slack-openid`, `twitch`.
```php
// Redirect
return Socialite::driver('google')->redirect();

// Callback
$socialUser = Socialite::driver('google')->user();
// Or for stateless APIs:
$socialUser = Socialite::driver('google')->stateless()->user();
```
