## Validation (`BlitzPHP\Validation\*`)

- Prefer dedicated FormRequest-style validation classes extending `BlitzPHP\Validation\DataValidation` (`Validations/` or `app/Validations/`):
  ```php
  <?php

  declare(strict_types=1);

  namespace App\Validations;

  use BlitzPHP\Http\Request;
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
- Note the custom message separator is a **colon** (`'field:rule'`), matching `dimtrovich/validation` (not dot `'field.rule'` unless documented for nested keys).
- In controllers, call `$validated = $this->validate(StoreArticleValidation::class);` (returns `ValidatedInput` with `all()`, `only()`, `except()`, `has()`), or inline `$this->validate([...rules...])` / `$this->validation([...])` (returns `Validation` with `fails()`, `errors()`, `safe()`).
