---
name: blitzphp-wolke
description: ORM ActiveRecord dans BlitzPHP via blitz-php/wolke (inspiré d'Eloquent) — Entités (app/Entities/), relations, eager loading, casts, attributs PHP 8 (#[Observe], #[ObservedBy], #[Scope], #[ScopedBy], #[CollectedBy], #[UseWolkeBuilder]), SoftDeletes et générateurs Klinge. S'active sur "Wolke", "Entity", "SoftDeletes", "Observe", "ObservedBy", "belongsTo", "hasMany" ou "make:entity".
version: 2.0.0
---

# Wolke ORM (`blitz-php/wolke`) — Référence

**Wolke** (*« nuage »*) est l'ORM ActiveRecord inspiré d'Eloquent pour BlitzPHP, bâti sur `blitz-php/database`. Il utilise les namespaces **`BlitzPHP\Wolke\*`** et **`BlitzPHP\Utilities\Iterable\Collection`** — n'importez **jamais** `Illuminate\Database\Eloquent\*`.

> **Skills associés** : `blitzphp-database` pour les repositories `Database\Model` & migrations, `blitzphp-api` pour la sérialisation via `Resource`.

## Documents de référence

| Référence | Quand la lire |
|---|---|
| `references/relations-and-queries.md` | Relations (`hasOne`, `hasMany`, `belongsToMany`, `morph*`), eager loading, `#[Scope]`, builders personnalisés |
| `references/casts-observers-softdeletes.md` | Casts natifs, accesseurs `Attribute`, `#[Observe]`/`#[ObservedBy]`, `SoftDeletes`, `make:entity` |

---

## Règles essentielles (avec justification)

1. **Les entités ActiveRecord étendent `BlitzPHP\Wolke\Entity` et vivent dans `app/Entities/`** — sépare clairement l'ORM des repositories Query Builder dans `app/Models/` (`BlitzPHP\Database\Model`).
2. **Chargez toujours les relations en avance (`with(['author', 'items'])`)** pour les listes et API Resources — élimine les requêtes N+1.
3. **Déclarez explicitement `$fillable` (ou `$guarded`) et `$casts` sur chaque entité** — protège contre l'assignation de masse et fournit des attributs typés (`AsIntBool`, Enums typés, `AsCollection`, `Json`).
4. **Typez exactement le retour des méthodes de relation** (`HasMany`, `BelongsTo`, `BelongsToMany`) — jamais d'union comme `HasMany|Article`.
5. **Gardez les entités centrées sur les données, relations, casts et petits helpers** — les transactions multi-entités et effets de bord vivent dans `Services/`.

---

## Anatomie d'une Entité (`app/Entities/Order.php`)

```php
<?php

declare(strict_types=1);

namespace App\Entities;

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

## Commandes Klinge & Amorçage

- Générer une entité : `php klinge make:entity Order`
- Générer un observer : `php klinge make:observer OrderObserver`
- Inspecter colonnes, casts et relations : `php klinge entity:show Order`
- À `app:init`, `BlitzPHP\Wolke\Listeners\Listener` enregistre automatiquement `ConnectionResolverInterface`, `EncrypterInterface`, la pagination et les observers dans `Observers/` annotés `#[Observe(Order::class)]`.

---

## Quand y recourir

- **Contraintes de requêtes complexes et réutilisables** : créez un builder dédié étendant `BlitzPHP\Wolke\Builder` et attachez-le via `#[UseWolkeBuilder(OrderBuilder::class)]`.
- **Opérations métier sur une collection de résultats** : sous-classez `BlitzPHP\Wolke\Collection` avec `#[CollectedBy(OrderCollection::class)]`.

---

## ❌ Anti-patterns

- ❌ Importer `Illuminate\Database\Eloquent\Model` ou `Illuminate\Support\Collection`.
- ❌ Placer des classes `BlitzPHP\Wolke\Entity` dans `app/Models/` quand le projet utilise `app/Models/` pour `BlitzPHP\Database\Model`.
- ❌ Envoyer des emails ou faire des appels HTTP depuis une méthode d'Entité (déléguez aux Services ou Observers).
- ❌ Accéder à des relations paresseuses dans une boucle `foreach` sans `with(...)`.
