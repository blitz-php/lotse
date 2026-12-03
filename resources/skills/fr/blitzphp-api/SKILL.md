---
name: blitzphp-api
description: Construire des APIs REST robustes avec BlitzPHP — RestController, ResourceController, DataValidation, BlitzPHP\Utilities\Resources\Resource, CORS, rate limiting et vérification HMAC de webhooks. S'active sur "RestController", "ResourceController", "DataValidation", "Resource", "API", "JSON", "CORS" ou "webhook".
version: 2.0.0
---

# BlitzPHP API REST — Référence

Les APIs REST BlitzPHP associent l'**ergonomie Laravel** (`Route::prefix('api/v1')`, validations `DataValidation`, transformateurs typés `Resource`) et la puissance de **`BlitzPHP\Controllers\RestController`** (`_remap()`, `before()`, `after()`, `handleException()`, et helpers `ApiResponseTrait`).

> **Skills associés** : `blitzphp-core` pour le routage & les middlewares, `blitzphp-schild` / `blitzphp-vollmacht` pour l'auth par token/OAuth2, `blitzphp-wolke` / `blitzphp-database` pour les données.

## Documents de référence

| Référence | Quand la lire |
|---|---|
| `references/rest-controllers.md` | `RestController` vs `ResourceController`, `_remap`, `initialize()`, `handleException()`, pagination |
| `references/validation-and-resources.md` | `DataValidation`, `Rule::unique/exists`, `ValidatedInput`, `BlitzPHP\Utilities\Resources\Resource` |
| `references/security-errors-webhooks.md` | Codes HTTP, `Cors`, `ThrottleRequests`, vérification HMAC des webhooks & idempotence |

---

## Règles directrices (avec justification)

1. **Étendez un unique contrôleur de base `App\Controllers\Api\BaseApiController` (héritant de `RestController` ou `ResourceController`)** — centralise `initialize()` (hydratation de `$this->user`) et `handleException()` (conversion des `ValidationException` & erreurs métier en JSON uniforme).
2. **Versionnez vos APIs publiques dans l'URL et les namespaces** (`/api/v1/...` -> `App\Controllers\Api\V1\...`) — permet de publier une `V2` sans casser les clients existants.
3. **Validez dans des classes `DataValidation` dédiées** — sépare les règles, la normalisation `data()` et les messages `:regle` de la logique du contrôleur.
4. **Formatez vos sorties via `BlitzPHP\Utilities\Resources\Resource`** — évite toute fuite involontaire de colonnes internes (`password_hash`) et fige le contrat JSON.
5. **Ne retournez jamais HTTP `200` en cas d'erreur** — utilisez les helpers sémantiques (`respondBadRequest` 400, `respondUnauthorized` 401, `respondForbidden` 403, `respondNotFound` 404, `respondConflict` 409).

---

## Pattern Routage & Contrôleur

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
            message: __('Commandes récupérées.'),
        );
    }

    public function create(OrderService $orders): ResponseInterface
    {
        $input = $this->validate(StoreOrderValidation::class);
        $order = $orders->createForUser($this->user, $input->all());

        return $this->respondCreated(
            result: OrderResource::make($order),
            message: __('Commande créée.'),
        );
    }

    public function show($id = null): ResponseInterface
    {
        $order = Order::with(['items', 'customer'])->find($id);
        if ($order === null) {
            return $this->respondNotFound(__('Commande introuvable.'));
        }

        return $this->respondSuccess(result: OrderResource::make($order));
    }
}
```

---

## Quand y recourir

- **Exceptions métier mappées en codes HTTP** : créez des exceptions dédiées (ex. `InsufficientBalanceException`, `DataVerifyException`) et interceptez-les dans `BaseApiController::handleException()` afin de garder vos Services indépendants de HTTP.
- **Transitions hors CRUD** (ex. `POST /api/v1/orders/(:num)/cancel`) : déléguez à une méthode de Service dédiée ou une Action `CancelOrderAction` plutôt que de surcharger `update()`.

---

## ❌ Anti-patterns

- ❌ Ajouter un type étroit (`show(int $id = null)`) en surchargeant `ResourceController::show($id = null)` — casse la compatibilité de signature PHP.
- ❌ Retourner des modèles bruts sans `Resource::make()` / `Resource::collection()` sur une API publique.
- ❌ Vérifier les champs manuellement avec `if ($this->request->post('amount') <= 0)` dans le contrôleur au lieu d'utiliser `DataValidation`.
- ❌ Exposer les stack traces (`$ex->getTrace()`) hors dev (`! on_dev()`).
- ❌ Mettre un middleware `auth:tokens` sur une route de webhook tiers (utilisez la vérification de signature HMAC).
