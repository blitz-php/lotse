# Validation & API Resources

## `DataValidation` (FormRequest-Style Classes)
Extend `BlitzPHP\Validation\DataValidation` for clean, reusable request validation:
```php
class UpdateUserValidation extends DataValidation
{
    protected string $source = 'post';

    protected function rules(): array
    {
        $id = $this->data('id');
        return [
            'email' => ['required', 'email', Rule::unique('users')->withoutTrashed()->ignore($id)],
            'name'  => ['required', 'string', 'max:100'],
        ];
    }

    protected function messages(): array
    {
        return [
            'email:required' => __('Email is required.'),
            'email:unique'   => __('Email is already taken.'),
        ];
    }
}
```
Notice the colon syntax `'field:rule'` for custom error messages.
In controllers: `$input = $this->validate(UpdateUserValidation::class, ['id' => $id]);`.

## API Resources (`BlitzPHP\Utilities\Resources\Resource`)
Transform entities or models consistently for JSON APIs:
- Declare typed public properties (`public int $id; public string $name; public ?RoleResource $role = null;`).
- Set `protected bool $preserveNullValues = true;` if null attributes should remain in JSON output.
- Use `UserResource::make($entity)` or `UserResource::collection($paginator)`.
