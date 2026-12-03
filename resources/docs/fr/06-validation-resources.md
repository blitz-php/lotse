# Validation & Resources API

## `DataValidation` (classes FormRequest)
Étendez `BlitzPHP\Validation\DataValidation` pour encapsuler vos règles de validation :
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
            'email:required' => __('L\'adresse email est obligatoire.'),
            'email:unique'   => __('Cet email est déjà utilisé.'),
        ];
    }
}
```
Notez le séparateur deux-points `'champ:regle'` pour les messages personnalisés.
Dans le contrôleur : `$input = $this->validate(UpdateUserValidation::class, ['id' => $id]);`.

## Resources API (`BlitzPHP\Utilities\Resources\Resource`)
Formatez uniformément vos entités en JSON :
- Déclarez des propriétés publiques typées (`public int $id; public string $name; public ?RoleResource $role = null;`).
- Définissez `protected bool $preserveNullValues = true;` pour conserver les propriétés nulles.
- Appelez `UserResource::make($entity)` ou `UserResource::collection($paginator)`.
