---
name: blitzphp-api
description: Build RESTful APIs in BlitzPHP using Route::facade, RestController/ResourceController, DataValidation, BlitzPHP\Utilities\Resources\Resource, and PSR-15 middlewares.
---

# BlitzPHP REST API Development

## Routing (`app/Routes/api.php` or `app/Config/routes.php`)
```php
use BlitzPHP\Facades\Route;

Route::prefix('api/v1')->middleware('api')->namespace('App\Controllers\Api')->group(function (): void {
    Route::get('articles', 'ArticlesController::index')->name('api.articles.index');
    Route::post('articles', 'ArticlesController::create')->name('api.articles.create');
    Route::get('articles/(:num)', 'ArticlesController::show/$1')->name('api.articles.show');
});
```

## Controllers (`RestController` / `ResourceController`)
Extend `App\Controllers\AppController` (which extends `BlitzPHP\Controllers\RestController` or `ResourceController`):
- Hydrate user/context in `initialize(ServerRequestInterface $request, ResponseInterface $response, LoggerInterface $logger)`.
- Convert `ValidationException` & domain errors in `handleException(Throwable $ex)`.
- Semantic response helpers:
  - `$this->respondSuccess(result: $data, message: __('OK'))`
  - `$this->respondCreated($data, __('Created'))`
  - `$this->respondUpdated($data, __('Updated'))`
  - `$this->respondDeleted($data, __('Deleted'))`
  - `$this->respondBadRequest($errors)` / `$this->respondUnauthorized(...)` / `$this->respondForbidden(...)` / `$this->respondNotFound(...)` / `$this->respondConflict(...)`

## FormRequest-Style Validation (`DataValidation`)
```php
use BlitzPHP\Validation\DataValidation;
use BlitzPHP\Validation\Rule;

class StoreArticleValidation extends DataValidation
{
    protected string $source = 'post';

    protected function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'slug'  => ['required', Rule::unique('articles')->withoutTrashed()],
        ];
    }

    protected function messages(): array
    {
        return ['title:required' => __('Title is required.')];
    }
}
```
Call `$post = $this->validate(StoreArticleValidation::class);` inside the controller action.

## API Resources (`BlitzPHP\Utilities\Resources\Resource`)
- Define typed public properties on subclasses of `Resource` (`public int $id; public string $title;`).
- Return `ArticleResource::make($entity)` or `ArticleResource::collection($paginator)`.
