## Validation (`BlitzPHP\Validation\*`)

- Privilégiez les classes dédiées étendant `BlitzPHP\Validation\DataValidation` (`Validations/` ou `app/Validations/`) :
  ```php
  <?php

  declare(strict_types=1);

  namespace App\Validations;

  use BlitzPHP\Validation\DataValidation;
  use BlitzPHP\Validation\Rule;

  class StoreArticleValidation extends DataValidation
  {
      protected string $source = 'post';

      protected function rules(): array
      {
          return [
              'title' => ['required', 'string', 'max:150'],
              'slug'  => ['required', 'string', Rule::unique('articles')->withoutTrashed()],
          ];
      }

      protected function messages(): array
      {
          return [
              'title:required' => __('Le titre est obligatoire.'),
          ];
      }
  }
  ```
- Le séparateur des messages personnalisés est le **deux-points** (`'champ:regle'`).
- Dans les contrôleurs : `$validated = $this->validate(StoreArticleValidation::class);` (retourne `ValidatedInput` avec `all()`, `only()`, `except()`, `has()`), ou en ligne `$this->validate([...])` / `$this->validation([...])` (retourne `Validation` avec `fails()`, `errors()`, `safe()`).
