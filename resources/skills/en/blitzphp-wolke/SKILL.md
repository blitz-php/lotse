---
name: blitzphp-wolke
description: ActiveRecord ORM in BlitzPHP via blitz-php/wolke (Eloquent-inspired) — Entities (app/Entities/), relations, eager loading, casts, PHP 8 attributes (#[Observe], #[ObservedBy], #[Scope], #[ScopedBy], #[CollectedBy], #[UseWolkeBuilder]), SoftDeletes, and Klinge generators. Activates on mentions of "Wolke", "Entity", "SoftDeletes", "Observe", "ObservedBy", "belongsTo", "hasMany", or "make:entity".
version: 2.0.0
---

# Wolke ORM (`blitz-php/wolke`) — Reference

**Wolke** (*"cloud"*) is BlitzPHP's Eloquent-inspired ActiveRecord ORM built on top of `blitz-php/database`. It uses **`BlitzPHP\Wolke\*`** namespaces and **`BlitzPHP\Utilities\Iterable\Collection`** — **never** import `Illuminate\Database\Eloquent\*`.

> **Related skills**: `blitzphp-database` for `Database\Model` repositories & migrations, `blitzphp-api` for formatting entities with `Resource`.

## Reference Documents

| Reference | When to read |
|---|---|
| `references/relations-and-queries.md` | Relations (`hasOne`, `hasMany`, `belongsToMany`, `morph*`), eager loading, `#[Scope]`, custom builders |
| `references/casts-observers-softdeletes.md` | Built-in casts, `Attribute` accessors, `#[Observe]`/`#[ObservedBy]`, `SoftDeletes`, `make:entity` |

---

## Core Rules (With Reasons)

1. **ActiveRecord ORM classes extend `BlitzPHP\Wolke\Entity` and live in `app/Entities/`** — keeps ORM entities cleanly separated from Query-Builder repositories in `app/Models/` (`BlitzPHP\Database\Model`).
2. **Always eager-load relationships used in loops or API resources (`with(['author', 'items'])`)** — eliminates N+1 queries on list endpoints.
3. **Declare explicit `$fillable` (or `$guarded`) and `$casts` on every entity** — protects against mass-assignment bugs and gives strongly typed attributes (`AsIntBool`, backed Enums, `AsCollection`, `Json`).
4. **Type-hint relation return types accurately** (`HasMany`, `BelongsTo`, `BelongsToMany`) — never write union types like `HasMany|Article`.
5. **Keep entities focused on data, relations, casts, and small attribute helpers** — multi-entity transactions and external side effects belong in `Services/`.

---

## Entity Anatomy (`app/Entities/Order.php`)

```php
<?php

declare(strict_types=1);

namespace App\Entities;

use App\Casts\MoneyCast;
use App\Enums\OrderStatus;
use App\Observers\OrderObserver;
use BlitzPHP\Wolke\Attributes\ObservedBy;
use BlitzPHP\Wolke\Casts\AsIntBool;
use BlitzPHP\Wolke\Casts\Attribute;
use BlitzPHP\Wolke\Entity;
use BlitzPHP\Wolke\Relations\BelongsTo;
use BlitzPHP\Wolke\Relations\HasMany;
use BlitzPHP\Wolke\SoftDeletes;

#[ObservedBy(OrderObserver::class)]
class Order extends Entity
{
    use SoftDeletes;

    protected string $table = 'orders';

    protected array $fillable = [
        'customer_id',
        'reference',
        'status',
        'total',
        'is_paid',
    ];

    protected array $casts = [
        'status'  => OrderStatus::class,
        'is_paid' => AsIntBool::class,
        'paid_at' => 'datetime',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'order_id');
    }

    public function isPaid(): bool
    {
        return $this->status === OrderStatus::PAID;
    }

    protected function displayLabel(): Attribute
    {
        return new Attribute(get: fn (): string => "#{$this->reference}");
    }
}
```

---

## Klinge Commands & Bootstrap

- Generate entity: `php klinge make:entity Order`
- Generate observer: `php klinge make:observer OrderObserver`
- Inspect columns, casts, and relations: `php klinge entity:show Order`
- At `app:init`, `BlitzPHP\Wolke\Listeners\Listener` automatically binds `ConnectionResolverInterface`, `EncrypterInterface`, pagination state, and discovers observers in `Observers/` annotated with `#[Observe(Order::class)]`.

---

## Reach for These When the Situation Calls For It

- **Complex reusable query constraints**: extract a custom builder extending `BlitzPHP\Wolke\Builder` and attach it with `#[UseWolkeBuilder(OrderBuilder::class)]` instead of bloating the entity with dozens of scopes.
- **Collection-level domain helpers**: subclass `BlitzPHP\Wolke\Collection` and register it with `#[CollectedBy(OrderCollection::class)]`.

---

## ❌ Anti-Patterns

- ❌ Importing `Illuminate\Database\Eloquent\Model` or `Illuminate\Support\Collection`.
- ❌ Placing `BlitzPHP\Wolke\Entity` subclasses inside `app/Models/` when the project uses `app/Models/` for `BlitzPHP\Database\Model`.
- ❌ Putting HTTP requests, redirects, or email-sending inside an Entity method (move side effects to Services or Observers).
- ❌ Accessing lazy relations inside `foreach` loops over collections or paginators without `with(...)`.
