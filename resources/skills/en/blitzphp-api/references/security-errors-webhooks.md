# API Security, CORS, Rate Limiting & Webhooks

## CORS (`app/Config/cors.php` + `Cors` Middleware)

- Apply `\BlitzPHP\Middlewares\Cors::class` in `app/Config/middlewares.php` (`globals.before` or `api` group).
- Handle browser preflight `OPTIONS` requests cleanly in `app/Routes/api.php`:
  ```php
  Route::options('(:any)', static fn ($params, $request, $response) => $response->withType('application/json'));
  ```
- Restrict `allowed_origins` in production instead of leaving `*` on credentialed endpoints.

## Rate Limiting (`ThrottleRequests` / `auth-rates`)

- Built-in middleware `'throttle:60,1'` (60 requests per 1 minute) uses `BlitzPHP\RateLimiter\Throttler`.
- For Schild login/magic-link endpoints, use Schild's `'auth-rates'` middleware.

## Receiving Webhooks Safely

Never put user-token middleware on third-party webhook routes. Instead:
1. Read the **raw body** (`$rawBody = (string) $this->request->getBody();`) before JSON decoding so the signature matches byte-for-byte.
2. Verify HMAC signature with **`hash_equals()`** (constant-time comparison):
   ```php
   $expected = hash_hmac('sha256', $rawBody, (string) config('webhooks.secret', ''));
   $provided = $this->request->header('X-Signature');

   if (! is_string($provided) || ! hash_equals($expected, $provided)) {
       return $this->respondUnauthorized('Invalid webhook signature.');
   }
   ```
3. Enforce **idempotency** by storing the provider's event ID / `merchant_ref` with a unique constraint and returning `200` on duplicate deliveries without re-running side effects.
4. Offload slow processing (emails, PDFs, downstream HTTP calls) to a `BlitzPHP\Queue\Job` and return `200`/`202` quickly.
