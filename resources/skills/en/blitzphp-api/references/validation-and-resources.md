# `DataValidation` & `Resource` Transformers Reference

## FormRequest-Style `DataValidation`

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
     * Source: 'all' | 'post' | 'get' | 'cookie' | 'post|get'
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
        $id = $this->data('id'); // passed via $this->validate(StoreProductValidation::class, ['id' => $id])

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
        // Note: separator is COLON (:), not dot!
        return [
            'name:required' => __('Product name is required.'),
            'sku:unique'    => __('This SKU is already in use.'),
        ];
    }

    protected function attributes(): array
    {
        return [
            'items.*.qty' => __('item quantity'),
        ];
    }
}
```

### Consuming Validated Input in Controllers
- `$validated = $this->validate(StoreProductValidation::class, ['id' => $id]);`
  - Returns `ValidatedInput`: `$validated->all()`, `$validated->only(['name', 'price'])`, `$validated->except(['id'])`, `$validated->has('sku')`, `$validated->get('sku')`.
  - Throws `BlitzPHP\Exceptions\ValidationException` on failure (caught automatically by `RestController::handleException()`).

## API Resources (`BlitzPHP\Utilities\Resources\Resource`)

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
        return number_format($this->price, 2, '.', ' ') . ' XAF';
    }
}
```

- Single item: `ProductResource::make($product)`
- List / Paginator: `ProductResource::collection($paginator)`
- Override `extractPaginationData($paginator)` on a shared `App\Resources\BaseResource` if your API expects a custom pagination envelope.
