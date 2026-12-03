---
name: blitzphp-api
description: Build production RESTful APIs in BlitzPHP using RestController, ResourceController, DataValidation, BlitzPHP\Utilities\Resources\Resource, CORS, throttling, and webhook verification. Activates on mentions of "RestController", "ResourceController", "DataValidation", "Resource", "API", "JSON response", "CORS", or "webhook".
version: 2.0.0
---

# BlitzPHP REST API — Reference

BlitzPHP REST APIs combine **Laravel ergonomics** (`Route::prefix('api/v1')`, FormRequest-style `DataValidation`, typed `Resource` transformers) with **`BlitzPHP\Controllers\RestController`** (`_remap()`, `before()`, `after()`, `handleException()`, and `ApiResponseTrait` semantic helpers).

> **Related skills**: `blitzphp-core` for routing & middlewares, `blitzphp-schild` / `blitzphp-vollmacht` for token/OAuth2 auth, `blitzphp-wolke` / `blitzphp-database` for data access.

## Reference Documents

| Reference | When to read |
|---|---|
| `references/rest-controllers.md` | `RestController` vs `ResourceController`, `_remap`, `initialize()`, `handleException()`, pagination |
| `references/validation-and-resources.md` | `DataValidation`, `Rule::unique/exists`, `ValidatedInput`, `BlitzPHP\Utilities\Resources\Resource` |
| `references/security-errors-webhooks.md` | Status code guide, `Cors`, `ThrottleRequests`, HMAC webhook verification & idempotency |

---

## Guiding Rules (With Reasons)

1. **Extend a single app-wide `App\Controllers\Api\BaseApiController` (extending `RestController` or `ResourceController`)** — centralizes `initialize()` (hydrating `$this->user`) and `handleException()` (converting `ValidationException` & domain errors into consistent JSON envelopes).
2. **Version public APIs in URLs and namespaces** (`/api/v1/...` -> `App\Controllers\Api\V1\...`) — breaking changes ship as `V2` without breaking existing mobile or third-party clients.
3. **Validate in `DataValidation` classes, never inline in large endpoints** — separates validation rules, `data()` normalization, and `:rule` messages from controller flow.
4. **Shape responses through `BlitzPHP\Utilities\Resources\Resource`** — prevents accidental leakage of internal columns (`password_hash`, internal flags) and keeps JSON contracts explicit.
5. **Never return HTTP `200` for failures** — always use the matching semantic responder (`respondBadRequest` 400, `respondUnauthorized` 401, `respondForbidden` 403, `respondNotFound` 404, `respondConflict` 409, `failValidation` / 422).

---

## Routing & Controller Pattern

```php
// app/Routes/api.php
use BlitzPHP\Facades\Route;

Route::prefix('api/v1')->middleware('api')->namespace('App\Controllers\Api\V1')->group(function (): void {
    Route::post('auth/login', 'AuthController::login')->middleware('auth-rates');

    Route::middleware('auth:tokens')->group(function (): void {
        Route::get('orders', 'OrdersController::index')->name('api.v1.orders.index');
        Route::post('orders', 'OrdersController::create')->name('api.v1.orders.create');
        Route::get('orders/(:num)', 'OrdersController::show/$1')->name('api.v1.orders.show');
    });
});
```

```php
<?php

declare(strict_types=1);

namespace App\Controllers\Api\V1;

use App\Entities\Order;
use App\Resources\OrderResource;
use App\Services\OrderService;
use App\Validations\StoreOrderValidation;
use Psr\Http\Message\ResponseInterface;

class OrdersController extends BaseApiController
{
    public function index(): ResponseInterface
    {
        $limit  = min(100, max(1, (int) $this->request->query('per_page', 20)));
        $orders = Order::with(['customer'])
            ->latest('id')
            ->paginate($limit);

        return $this->respondSuccess(
            result: OrderResource::collection($orders),
            message: __('Orders retrieved.'),
        );
    }

    public function create(OrderService $orders): ResponseInterface
    {
        $input = $this->validate(StoreOrderValidation::class);
        $order = $orders->createForUser($this->user, $input->all());

        return $this->respondCreated(
            result: OrderResource::make($order),
            message: __('Order created.'),
        );
    }

    public function show($id = null): ResponseInterface
    {
        $order = Order::with(['items', 'customer'])->find($id);
        if ($order === null) {
            return $this->respondNotFound(__('Order not found.'));
        }

        return $this->respondSuccess(result: OrderResource::make($order));
    }
}
```

---

## Reach for These When the Situation Calls For It

- **Domain exceptions with HTTP status mapping**: create dedicated exceptions (e.g. `InsufficientBalanceException`, `DataVerifyException`) and map them inside `BaseApiController::handleException()` so services stay HTTP-agnostic while endpoints return clean 400/409/422 JSON payloads.
- **Non-CRUD transitions** (e.g. `POST /api/v1/orders/(:num)/cancel`): delegate to a dedicated Service method or invokable `CancelOrderAction` rather than stuffing state transitions into `update()`.

---

## ❌ Anti-Patterns

- ❌ Adding narrow type hints (`show(int $id = null)`) when overriding `ResourceController::show($id = null)` — breaks PHP method signature compatibility.
- ❌ Returning raw Wolke/Database models directly without `Resource::make()` / `Resource::collection()` on public endpoints.
- ❌ Writing `if ($this->request->post('amount') <= 0)` checks in controllers instead of `DataValidation`.
- ❌ Exposing stack traces (`$ex->getTrace()`) when `! on_dev()` — `RestController::handleException()` guards against this in production.
- ❌ Putting `auth:tokens` middleware on third-party webhook routes (webhooks use HMAC signature verification instead).
