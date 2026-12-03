# Sécurité API, CORS, Rate Limiting & Webhooks

## CORS (`app/Config/cors.php` + Middleware `Cors`)

- Activez `\BlitzPHP\Middlewares\Cors::class` dans `app/Config/middlewares.php` (`globals.before` ou groupe `api`).
- Gérez les requêtes preflight `OPTIONS` dans `app/Routes/api.php` :
  ```php
  Route::options('(:any)', static fn ($params, $request, $response) => $response->withType('application/json'));
  ```
- Restreignez `allowed_origins` en production.

## Rate Limiting (`ThrottleRequests` / `auth-rates`)

- Le middleware `'throttle:60,1'` limite à 60 requêtes par minute via `BlitzPHP\RateLimiter\Throttler`.
- Pour les routes d'authentification Schild, utilisez `'auth-rates'`.

## Réception sécurisée des Webhooks

N'appliquez jamais de middleware token utilisateur sur un endpoint webhook. À la place :
1. Lisez le **corps brut** (`$rawBody = (string) $this->request->getBody();`) avant tout `json_decode()`.
2. Vérifiez la signature HMAC en temps constant avec **`hash_equals()`** :
   ```php
   $expected = hash_hmac('sha256', $rawBody, (string) config('webhooks.secret', ''));
   $provided = $this->request->header('X-Signature');

   if (! is_string($provided) || ! hash_equals($expected, $provided)) {
       return $this->respondUnauthorized('Signature webhook invalide.');
   }
   ```
3. Garantissez l'**idempotence** en enregistrant l'identifiant d'événement / `merchant_ref` avec contrainte unique et en renvoyant `200` sans ré-exécuter le traitement sur les doublons.
4. Déléguez les traitements lents (emails, PDF, webhooks sortants) à un `BlitzPHP\Queue\Job`.
