## Routing, Controllers & HTTP

### Routing (`BlitzPHP\Facades\Route`)
- Routes live in `app/Config/routes.php`, split files `app/Routes/{api,web}.php` (configured via `app/Config/routing.php` `'route_files'`), or module `Config/routes.php` (auto-discovered).
- Use `Route::prefix()`, `Route::subdomain()`, `Route::middleware()`, `Route::namespace()`, `Route::controller()`, `Route::name()`, `Route::resource()`, `Route::presenter()`, and custom placeholders (`Route::addPlaceholder(...)` with `(:num)`, `(:alphanum)`, `(:slug)`, `(:any)`).
- Forward captured segments using `$1`, `$2` (e.g. `'Controller::show/$1'`).

### Controllers (`BlitzPHP\Controllers\*`)
- **API / REST**: extend `BlitzPHP\Controllers\RestController` or `ResourceController` (often via `App\Controllers\AppController`).
  - Override `initialize(ServerRequestInterface $request, ResponseInterface $response, LoggerInterface $logger)` to hydrate `$this->user` or shared request attributes.
  - Override `handleException(Throwable $ex)` to convert `ValidationException` / domain errors into standardized JSON responses.
  - Use built-in semantic helpers: `$this->respondSuccess(...)`, `$this->respondCreated(...)`, `$this->respondUpdated(...)`, `$this->respondDeleted(...)`, `$this->respondBadRequest(...)`, `$this->respondUnauthorized(...)`, `$this->respondForbidden(...)`, `$this->respondNotFound(...)`, `$this->respondConflict(...)`.
- **MVC / Web**: extend `BlitzPHP\Controllers\ApplicationController` or `ResourcePresenter` (`$this->view(...)`, `$this->render(...)`).

### API Resources & Middlewares
- Transform payloads consistently using `BlitzPHP\Utilities\Resources\Resource` (`MyResource::make($entity)` / `MyResource::collection($paginator)`).
- Middlewares implement PSR-15 `MiddlewareInterface::process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface` (optionally extending `BlitzPHP\Middlewares\BaseMiddleware` for parameterized aliases via `$fillable`).
- Register aliases, groups (`api`, `web`), and globals in `app/Config/middlewares.php`.
