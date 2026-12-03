# Relations Wolke, Requêtes & Builders personnalisés

## Relations supportées (`BlitzPHP\Wolke\Relations\*`)

| Relation | Méthode | Type de retour |
|---|---|---|
| Un-à-Un | `$this->hasOne(Profile::class)` | `HasOne` |
| Inverse Un-à-Un / Plusieurs | `$this->belongsTo(User::class)` | `BelongsTo` |
| Un-à-Plusieurs | `$this->hasMany(Post::class)` | `HasMany` |
| Plusieurs-à-Plusieurs | `$this->belongsToMany(Role::class)->using(UserRole::class)->withPivot('assigned_at')` | `BelongsToMany` |
| Has One Through | `$this->hasOneThrough(Owner::class, Car::class)` | `HasOneThrough` |
| Has Many Through | `$this->hasManyThrough(Deployment::class, Environment::class)` | `HasManyThrough` |
| Polymorphique Un / Plusieurs | `$this->morphOne(...)` / `$this->morphMany(...)` | `MorphOne` / `MorphMany` |
| Polymorphique Inverse | `$this->morphTo()` | `MorphTo` |
| Polymorphique N-à-N | `$this->morphToMany(...)` | `MorphToMany` |

Les classes pivots étendent `BlitzPHP\Wolke\Relations\Pivot` (ou `MorphPivot`).

## Requêtes fluides & Pagination

```php
$orders = Order::with(['customer', 'items.product'])
    ->when($status, static fn ($q, $s) => $q->where('status', $s))
    ->whereLikeAny(['reference', 'customer_email'], $search)
    ->whereHas('items', static fn ($q) => $q->where('qty', '>', 0))
    ->orderByDesc('created_at')
    ->paginate($perPage);
```

## Scopes & Builders personnalisés (`BlitzPHP\Wolke\Attributes\*`)

- **Scope local via attribut** :
  ```php
  use BlitzPHP\Wolke\Attributes\Scope;
  use BlitzPHP\Wolke\Builder;

  #[Scope]
  protected function paid(Builder $query): void
  {
      $query->where('status', 'paid');
  }
  ```
- **Scope global** : `#[ScopedBy(ActiveTenantScope::class)]` sur l'Entité.
- **Builder personnalisé (`#[UseWolkeBuilder(OrderBuilder::class)]`)** :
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
