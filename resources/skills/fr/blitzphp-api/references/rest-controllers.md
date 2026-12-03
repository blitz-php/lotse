# Référence `RestController` & `ResourceController`

## Fonctionnement de `RestController::_remap()`

Chaque requête adressée à un `RestController` passe par `_remap(string $method, array $params)` :
1. Vérifie l'existence de la méthode `$this->{$method}` (sinon `respondNotImplemented`).
2. Exécute `$this->before($method, $params)` — court-circuite si une `ResponseInterface` est retournée.
3. Applique les contrôles `config('rest')` (`force_https`, `ajax_only`, listes IP).
4. Appelle `[$this, $method]` via le conteneur PHP-DI (autorisant l'injection de Services directement en paramètres de méthode !).
5. Intercepte les exceptions dans `handleException(Throwable $ex)`.
6. Exécute `$this->after($method, $params, $response)`.

## Exemple de `BaseApiController`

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
                message: __('Validation échouée.'),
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

## Helpers de `ApiResponseTrait`

| Méthode | Statut HTTP | Usage |
|---|---|---|
| `respondSuccess($result, $message)` | `200` | Lecture, liste, succès d'action |
| `respondCreated($result, $message)` | `201` | Ressource créée |
| `respondUpdated($result, $message)` | `200` | Ressource mise à jour |
| `respondDeleted($result, $message)` | `200` | Ressource supprimée |
| `respondNoContent()` | `204` | Suppression sans corps |
| `respondBadRequest($message, $code, $errors)` | `400` | Erreur de validation / requête invalide |
| `respondUnauthorized($message, $code)` | `401` | Authentification manquante ou expirée |
| `respondForbidden($message, $code)` | `403` | Droits insuffisants |
| `respondNotFound($message, $code)` | `404` | Ressource introuvable |
| `respondConflict($message, $code)` | `409` | Conflit / doublon d'idempotence |
| `respondTooManyRequests($message)` | `429` | Quota de requêtes dépassé |
| `respondInternalError($message)` | `500` | Erreur serveur non gérée |

Personnalisez les noms des champs de l'enveloppe (`status`, `message`, `code`, `errors`, `result`) dans `app/Config/rest.php`.
