# Wolke Relations, Queries & Custom Builders

## Supported Relationships (`BlitzPHP\Wolke\Relations\*`)

| Relationship | Method | Return type |
|---|---|---|
| One-to-One | `$this->hasOne(Profile::class)` | `HasOne` |
| Inverse One-to-One / Many | `$this->belongsTo(User::class)` | `BelongsTo` |
| One-to-Many | `$this->hasMany(Post::class)` | `HasMany` |
| Many-to-Many | `$this->belongsToMany(Role::class)->using(UserRole::class)->withPivot('assigned_at')` | `BelongsToMany` |
| Has One Through | `$this->hasOneThrough(Owner::class, Car::class)` | `HasOneThrough` |
| Has Many Through | `$this->hasManyThrough(Deployment::class, Environment::class)` | `HasManyThrough` |
| Polymorphic One / Many | `$this->morphOne(...)` / `$this->morphMany(...)` | `MorphOne` / `MorphMany` |
| Polymorphic Inverse | `$this->morphTo()` | `MorphTo` |
| Polymorphic Many-to-Many | `$this->morphToMany(...)` | `MorphToMany` |

Pivot classes extend `BlitzPHP\Wolke\Relations\Pivot` (or `MorphPivot`).

## Fluent Queries & Pagination

```php
$orders = Order::with(['customer', 'items.product'])
    ->when($status, static fn ($q, $s) => $q->where('status', $s))
    ->whereLikeAny(['reference', 'customer_email'], $search)
    ->whereHas('items', static fn ($q) => $q->where('qty', '>', 0))
    ->orderByDesc('created_at')
    ->paginate($perPage);
```

## Scopes & Custom Builders (`BlitzPHP\Wolke\Attributes\*`)

- **Local scope attribute**:
  ```php
  use BlitzPHP\Wolke\Attributes\Scope;
  use BlitzPHP\Wolke\Builder;

  #[Scope]
  protected function paid(Builder $query): void
  {
      $query->where('status', 'paid');
  }
  ```
- **Global scope attribute**: `#[ScopedBy(ActiveTenantScope::class)]` on the Entity class.
- **Custom Builder (`#[UseWolkeBuilder(OrderBuilder::class)]`)**:
  ```php
  <?php

  declare(strict_types=1);

  namespace App\Builders;

  use BlitzPHP\Wolke\Builder;

  class OrderBuilder extends Builder
  {
      public function paid(): self
      {
          return $this->where('status', 'paid');
      }
  }
  ```
