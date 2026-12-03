# `RestController` & `ResourceController` Reference

## How `RestController::_remap()` Works

Every request routed to a `RestController` passes through `_remap(string $method, array $params)`:
1. Verifies `$this->{$method}` exists (else `405` / `respondNotImplemented`).
2. Calls `$this->before($method, $params)` — if it returns a `ResponseInterface`, short-circuits execution.
3. Validates REST config rules (`force_https`, `ajax_only`, IP whitelist/blacklist).
4. Calls `[$this, $method]` via PHP-DI container (enabling method-level dependency injection for Services!).
5. Wraps exceptions in `handleException(Throwable $ex)`.
6. Calls `$this->after($method, $params, $response)`.

## Recommended `BaseApiController`

```php
<?php

declare(strict_types=1);

namespace App\Controllers\Api;

use BlitzPHP\Controllers\RestController;
use BlitzPHP\Exceptions\ValidationException;
use InvalidArgumentException;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Log\LoggerInterface;
use Throwable;

abstract class BaseApiController extends RestController
{
    protected mixed $user = null;

    public function initialize(ServerRequestInterface $request, ResponseInterface $response, LoggerInterface $logger): void
    {
        parent::initialize($request, $response, $logger);

        if (function_exists('auth') && auth()->loggedIn()) {
            $this->user = auth()->user();
        }
    }

    protected function handleException(Throwable $ex): ResponseInterface
    {
        if ($ex instanceof ValidationException) {
            return $this->respondBadRequest(
                message: __('Validation failed.'),
                errors: $ex->getErrors()->all(),
            );
        }

        if ($ex instanceof InvalidArgumentException) {
            return $this->respondBadRequest(message: $ex->getMessage());
        }

        return parent::handleException($ex);
    }
}
```

## `ApiResponseTrait` Helpers

| Method | HTTP Status | Typical usage |
|---|---|---|
| `respondSuccess($result, $message)` | `200` | Read, list, action success |
| `respondCreated($result, $message)` | `201` | Resource created |
| `respondUpdated($result, $message)` | `200` | Resource updated |
| `respondDeleted($result, $message)` | `200` | Resource deleted |
| `respondNoContent()` | `204` | Empty delete/ack |
| `respondBadRequest($message, $code, $errors)` | `400` | Validation / malformed payload |
| `respondUnauthorized($message, $code)` | `401` | Missing/expired auth |
| `respondForbidden($message, $code)` | `403` | Insufficient permissions |
| `respondNotFound($message, $code)` | `404` | Missing entity |
| `respondConflict($message, $code)` | `409` | Idempotency / duplicate state |
| `respondTooManyRequests($message)` | `429` | Rate limit exceeded |
| `respondInternalError($message)` | `500` | Unhandled server error |

Configure response envelope field names (`status`, `message`, `code`, `errors`, `result`) globally in `app/Config/rest.php`.
