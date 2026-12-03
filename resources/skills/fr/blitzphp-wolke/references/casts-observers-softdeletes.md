# Casts Wolke, Observers & SoftDeletes

## Casts intégrés (`BlitzPHP\Wolke\Casts\*`)

| Cast | Usage |
|---|---|
| `AsIntBool::class` | Convertit les colonnes `0`/`1` en `bool` PHP |
| `Json::class` | Encodage/décodage JSON |
| `AsArrayObject::class` | JSON vers `ArrayObject` |
| `AsCollection::class` | JSON vers `BlitzPHP\Utilities\Iterable\Collection` |
| `AsEncryptedArrayObject::class` | `ArrayObject` chiffré |
| `AsEncryptedCollection::class` | `Collection` chiffrée |
| `AsEnumArrayObject::class . ':' . TagEnum::class` | `ArrayObject` d'Enums typés |
| `AsEnumCollection::class . ':' . TagEnum::class` | `Collection` d'Enums typés |
| `AsFluent::class` | JSON vers objet fluide |
| `AsStringable::class` | Chaîne vers objet Stringable |
| `MyBackedEnum::class` | Cast direct vers un Enum PHP 8.1+ |
| `'datetime'`, `'date'`, `'immutable_datetime'` | Dates (`BlitzPHP\Utilities\DateTime\Date`) |

### Accesseurs & Mutateurs (`BlitzPHP\Wolke\Casts\Attribute`)
```php
protected function fullName(): Attribute
{
    return Attribute::make(
        get: fn (): string => trim("{$this->first_name} {$this->last_name}"),
    );
}
```

## Observers (`#[Observe]` & `#[ObservedBy]`)

Les observers placés dans `app/Observers/` et annotés avec `#[Observe(Order::class)]` sont découverts automatiquement à `app:init` (ou déclarés sur l'entité via `#[ObservedBy(OrderObserver::class)]`) :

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
Hooks supportés : `retrieved`, `creating`, `created`, `updating`, `updated`, `saving`, `saved`, `deleting`, `deleted`, `restoring`, `restored`, `forceDeleting`, `forceDeleted`.

## `SoftDeletes` (`BlitzPHP\Wolke\SoftDeletes`)

```php
$order->delete();              // renseigne deleted_at
$order->trashed();             // bool
Order::withTrashed()->find(1);
Order::onlyTrashed()->get();
$order->restore();
$order->forceDelete();
```
