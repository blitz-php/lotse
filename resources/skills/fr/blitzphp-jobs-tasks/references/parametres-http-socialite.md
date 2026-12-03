# Référence Parametres, Client HTTP & Socialite

## 1. Parametres (`blitz-php/parametres`)

Stockage persistant avec repli automatique sur `config($fichier)` :
- **Handlers** (`app/Config/parametres.php`) : `FileHandler` (défaut), `JsonHandler`, `DatabaseHandler`, `ArrayHandler`.
- **Notation pointée obligatoire** : `'fichier.cle'` (au moins un point, sinon `InvalidArgumentException`).
- **Lecture vs Écriture** :
  ```php
  // Lecture (1 argument) — repli sur config('app.site_name') si absent
  $name = parametre('app.site_name');

  // Lecture avec valeur par défaut personnalisée
  $name = service('parametres')->get('app.site_name', default: 'Mon App');

  // Écriture (2 arguments — même si le 2e vaut null !)
  parametre('app.site_name', 'SimplePay');
  ```
- Vider le cache : `php klinge parametres:clear --yes`.

## 2. Client HTTP (`blitz-php/http-client`)

Wrapper Guzzle fluide (`BlitzPHP\HttpClient\Request` & `Response`) :
```php
// TOUJOURS passer $shared = false lors d'appels vers des APIs distinctes
$client = service('httpclient', 'https://api.github.com', false);

$response = $client
    ->withHeaders(['Accept' => 'application/vnd.github+json'])
    ->withToken($token)
    ->timeout(10)
    ->retry(3, 250)
    ->get('/repos/blitz-php/framework');

if ($response->failed()) {
    // Lire $response->status(), $response->body(), ou appeler $response->throw()
}

$data = $response->json(); // ou ->object(), ->collect()
```
- `asJson()` et `http_errors => false` sont actifs par défaut.
- Supporte `asForm()`, `asMultipart()`, `attach()`, `withBasicAuth()`, `async()`.

## 3. Socialite (`blitz-php/socialite`)

Connexion OAuth sociale avec `BlitzPHP\Socialite\Facades\Socialite` :
- Configuration dans `app/Config/socialite.php` (`client_id`, `client_secret`, `redirect`, `scopes`).
- Pilotes intégrés : `github`, `facebook`, `google`, `linkedin`, `linkedin-openid`, `bitbucket`, `gitlab`, `twitter` (`twitter-oauth-2`), `x` (`x-oauth-2`), `slack`, `slack-openid`, `twitch`.
```php
// Redirection
return Socialite::driver('google')->redirect();

// Callback
$socialUser = Socialite::driver('google')->user();
// Ou pour une API sans session :
$socialUser = Socialite::driver('google')->stateless()->user();
```
