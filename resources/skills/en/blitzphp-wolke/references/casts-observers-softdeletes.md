# Wolke Casts, Observers & SoftDeletes

## Built-in Casts (`BlitzPHP\Wolke\Casts\*`)

| Cast | Purpose |
|---|---|
| `AsIntBool::class` | Maps integer `0`/`1` database columns to PHP `bool` |
| `Json::class` | JSON encode/decode |
| `AsArrayObject::class` | Casts JSON to `ArrayObject` |
| `AsCollection::class` | Casts JSON to `BlitzPHP\Utilities\Iterable\Collection` |
| `AsEncryptedArrayObject::class` | Encrypted `ArrayObject` |
| `AsEncryptedCollection::class` | Encrypted `Collection` |
| `AsEnumArrayObject::class . ':' . TagEnum::class` | ArrayObject of Backed Enums |
| `AsEnumCollection::class . ':' . TagEnum::class` | Collection of Backed Enums |
| `AsFluent::class` | Casts JSON to fluent object |
| `AsStringable::class` | Casts string to stringable helper |
| `MyBackedEnum::class` | Direct PHP 8.1+ Backed Enum cast |
| `'datetime'`, `'date'`, `'immutable_datetime'` | Date casts (`BlitzPHP\Utilities\DateTime\Date`) |

### Accessors & Mutators (`BlitzPHP\Wolke\Casts\Attribute`)
```php
protected function fullName(): Attribute
{
    return Attribute::make(
        get: fn (): string => trim("{$this->first_name} {$this->last_name}"),
    );
}
```

## Observers (`#[Observe]` & `#[ObservedBy]`)

Observers in `app/Observers/` annotated with `#[Observe(Order::class)]` are auto-discovered at `app:init` (or attach explicitly on the entity with `#[ObservedBy(OrderObserver::class)]`):

```php
<?php

declare(strict_types=1);

namespace App\Observers;

use App\Entities\Order;
use BlitzPHP\Wolke\Attributes\Observe;

#[Observe(Order::class)]
class OrderObserver
{
    public function creating(Order $order): void
    {
        $order->reference ??= 'ORD-' . strtoupper(bin2hex(random_bytes(4)));
    }
}
```
Supported lifecycle hooks: `retrieved`, `creating`, `created`, `updating`, `updated`, `saving`, `saved`, `deleting`, `deleted`, `restoring`, `restored`, `forceDeleting`, `forceDeleted`.

## `SoftDeletes` (`BlitzPHP\Wolke\SoftDeletes`)

```php
$order->delete();              // sets deleted_at
$order->trashed();             // bool
Order::withTrashed()->find(1);
Order::onlyTrashed()->get();
$order->restore();
$order->forceDelete();
```
