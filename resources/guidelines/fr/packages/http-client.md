## Client HTTP (`blitz-php/http-client`)

- Récupérez une instance isolée avec `service('httpclient', $baseUrl, false)` (**passez `$shared = false`** si vous appelez plusieurs APIs, car `Services::httpclient()` est partagé par défaut).
- API fluide (`BlitzPHP\HttpClient\Request`) : `asJson()`, `asForm()`, `asMultipart()`, `withToken()`, `withHeaders()`, `retry()`, `timeout()`, `get()`, `post()`, `put()`, `patch()`, `delete()`.
- `http_errors` vaut `false` par défaut : vérifiez `$response->successful()` / `$response->failed()` ou appelez `->throw()`.
