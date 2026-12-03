## HTTP Client (`blitz-php/http-client`)

- Access via `service('httpclient', $baseUrl, false)` (**pass `$shared = false`** when using multiple external APIs because `Services::httpclient()` defaults to `$shared = true` and mutates `baseUrl`!).
- Fluent Guzzle-backed API (`BlitzPHP\HttpClient\Request`): `asJson()` (default), `asForm()`, `asMultipart()`, `withToken()`, `withHeaders()`, `retry()`, `timeout()`, `get()`, `post()`, `put()`, `patch()`, `delete()`.
- `http_errors` defaults to `false`: always check `$response->successful()` / `$response->failed()` or call `->throw()`.
- `BlitzPHP\HttpClient\Response` supports `body()`, `json()`, `object()`, `collect()`, `status()`.
