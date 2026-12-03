---
name: blitzphp-api
description: Construire des APIs REST BlitzPHP avec Route::facade, RestController/ResourceController, DataValidation, BlitzPHP\Utilities\Resources\Resource et middlewares PSR-15.
---

# Développement d'API REST BlitzPHP

## Routage (`app/Routes/api.php` ou `app/Config/routes.php`)
```php
use BlitzPHP\Facades\Route;

Route::prefix('api/v1')->middleware('api')->namespace('App\Controllers\Api')->group(function (): void {
    Route::get('articles', 'ArticlesController::index')->name('api.articles.index');
    Route::post('articles', 'ArticlesController::create')->name('api.articles.create');
    Route::get('articles/(:num)', 'ArticlesController::show/$1')->name('api.articles.show');
});
```

## Contrôleurs (`RestController` / `ResourceController`)
Étendez `App\Controllers\AppController` (qui étend `BlitzPHP\Controllers\RestController` ou `ResourceController`) :
- Hydratez `$this->user` ou les attributs de requête dans `initialize(...)`.
- Convertissez les `ValidationException` et exceptions métier dans `handleException(Throwable $ex)`.
- Helpers de réponse : `$this->respondSuccess(...)`, `$this->respondCreated(...)`, `$this->respondUpdated(...)`, `$this->respondDeleted(...)`, `$this->respondBadRequest(...)`, `$this->respondUnauthorized(...)`, `$this->respondForbidden(...)`, `$this->respondNotFound(...)`, `$this->respondConflict(...)`.

## Validation (`DataValidation`)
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
        return ['title:required' => __('Le titre est obligatoire.')];
    }
}
```
Appelez `$post = $this->validate(StoreArticleValidation::class);` dans l'action du contrôleur.

## Resources API (`BlitzPHP\Utilities\Resources\Resource`)
- Déclarez des propriétés publiques typées (`public int $id; public string $title;`).
- Retournez `ArticleResource::make($entity)` ou `ArticleResource::collection($paginator)`.
