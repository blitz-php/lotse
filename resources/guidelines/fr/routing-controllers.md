## Routage, Contrôleurs & HTTP

### Routage (`BlitzPHP\Facades\Route`)
- Définitions dans `app/Config/routes.php`, fichiers dédiés `app/Routes/{api,web}.php` (via `app/Config/routing.php` `'route_files'`), ou `Config/routes.php` des modules/domaines.
- Utilisez `Route::prefix()`, `Route::subdomain()`, `Route::middleware()`, `Route::namespace()`, `Route::controller()`, `Route::name()`, `Route::resource()`, `Route::presenter()`, et les placeholders (`Route::addPlaceholder(...)`, `(:num)`, `(:alphanum)`, `(:slug)`, `(:any)`).
- Transférez les segments capturés avec `$1`, `$2` (ex: `'Controller::show/$1'`).

### Contrôleurs (`BlitzPHP\Controllers\*`)
- **API / REST** : étendez `BlitzPHP\Controllers\RestController` ou `ResourceController` (souvent via `App\Controllers\AppController`).
  - Surchargez `initialize(ServerRequestInterface $request, ResponseInterface $response, LoggerInterface $logger)` pour hydrater `$this->user` ou le contexte de requête.
  - Surchargez `handleException(Throwable $ex)` pour normaliser les `ValidationException` et erreurs métier en JSON.
  - Utilisez les helpers sémantiques : `$this->respondSuccess(...)`, `$this->respondCreated(...)`, `$this->respondUpdated(...)`, `$this->respondDeleted(...)`, `$this->respondBadRequest(...)`, `$this->respondUnauthorized(...)`, `$this->respondForbidden(...)`, `$this->respondNotFound(...)`, `$this->respondConflict(...)`.
- **Web / MVC** : étendez `BlitzPHP\Controllers\ApplicationController` ou `ResourcePresenter` (`$this->view(...)`, `$this->render(...)`).

### Resources API & Middlewares
- Formatez les réponses via `BlitzPHP\Utilities\Resources\Resource` (`MyResource::make($entity)` / `MyResource::collection($paginator)`).
- Les middlewares implémentent PSR-15 `MiddlewareInterface::process(...)` (ou étendent `BlitzPHP\Middlewares\BaseMiddleware` pour accepter des paramètres via `$fillable`).
- Déclarez alias, groupes (`api`, `web`) et globaux dans `app/Config/middlewares.php`.
