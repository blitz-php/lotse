# Référence `DataValidation` & Transformateurs `Resource`

## `DataValidation` (style FormRequest)

```php
<?php

declare(strict_types=1);

namespace App\Validations;

use BlitzPHP\Http\Request;
use BlitzPHP\Validation\DataValidation;
use BlitzPHP\Validation\Rule;

class StoreProductValidation extends DataValidation
{
    /**
     * Source : 'all' | 'post' | 'get' | 'cookie' | 'post|get'
     */
    protected string $source = 'post';

    protected function data(Request $request): array
    {
        return array_merge($request->post(), [
            'sku' => strtoupper(trim((string) $request->post('sku', ''))),
        ]);
    }

    protected function rules(): array
    {
        $id = $this->data('id'); // transmis via $this->validate(StoreProductValidation::class, ['id' => $id])

        return [
            'name'        => ['required', 'string', 'max:150'],
            'sku'         => ['required', 'string', 'max:64', Rule::unique('products')->withoutTrashed()->ignore($id)],
            'category_id' => ['required', 'integer', Rule::exists('categories', 'id')],
            'price'       => ['required', 'numeric', 'min:0'],
            'items'       => ['nullable', 'array'],
            'items.*.qty' => ['required_with:items', 'integer', 'min:1'],
        ];
    }

    protected function messages(): array
    {
        // Attention : le séparateur est DEUX-POINTS (:), pas le point !
        return [
            'name:required' => __('Le nom du produit est obligatoire.'),
            'sku:unique'    => __('Ce SKU est déjà utilisé.'),
        ];
    }

    protected function attributes(): array
    {
        return [
            'items.*.qty' => __('quantité de ligne'),
        ];
    }
}
```

### Récupérer les données validées
- `$validated = $this->validate(StoreProductValidation::class, ['id' => $id]);`
  - Retourne `ValidatedInput` : `$validated->all()`, `$validated->only([...])`, `$validated->except([...])`, `$validated->has('sku')`, `$validated->get('sku')`.
  - Lève `BlitzPHP\Exceptions\ValidationException` en cas d'échec (interceptée par `RestController::handleException()`).

## Resources API (`BlitzPHP\Utilities\Resources\Resource`)

```php
<?php

declare(strict_types=1);

namespace App\Resources;

use BlitzPHP\Utilities\Resources\Resource;

class ProductResource extends Resource
{
    protected bool $preserveNullValues = true;

    public int $id;
    public string $name;
    public string $sku;
    public float $price;
    public ?CategoryResource $category = null;

    protected array $appends = ['formatted_price'];

    public function getFormattedPriceAttribute(): string
    {
        return number_format($this->price, 2, ',', ' ') . ' XAF';
    }
}
```

- Élément unique : `ProductResource::make($product)`
- Liste / Paginator : `ProductResource::collection($paginator)`
- Surchargez `extractPaginationData($paginator)` sur une classe `App\Resources\BaseResource` si votre API suit un format de pagination spécifique.
