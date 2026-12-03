---
name: blitzphp-database-wolke
description: Persistance BlitzPHP avec blitz-php/database (Query Builder, Model, Migrations, Transactions) et blitz-php/wolke (Entity ActiveRecord, relations, casts, SoftDeletes, observers).
---

# Base de données & Wolke ORM

## Choisir entre `Database\Model` et `Wolke\Entity`
- **`Models/` (`BlitzPHP\Database\Model`)** : repositories Query Builder, requêtes d'agrégation, rapports, connexions secondaires (`protected ?string $group = 'sqlite';`). Instanciation via `model(MonModele::class)`.
- **`Entities/` (`BlitzPHP\Wolke\Entity`)** : ORM ActiveRecord avec relations, casts, `SoftDeletes` et observers. N'importez jamais `Illuminate\Database\Eloquent\*`.

## Query Builder & Transactions (`blitz-php/database`)
```php
$rows = db()->table('orders')
    ->select('id, status, total')
    ->where('status', 'paid')
    ->orderBy('created_at', 'DESC')
    ->limit(20)
    ->all();

db()->transaction(function (): void {
    // opérations atomiques
});
```
Note : `BaseConnection::query($sql, $bindings)` exécute du SQL paramétré ; `select()` appartient au Query Builder (`$db->table(...)`).

## Wolke ORM (`BlitzPHP\Wolke\Entity`)
```php
use BlitzPHP\Wolke\Attributes\ObservedBy;
use BlitzPHP\Wolke\Casts\AsIntBool;
use BlitzPHP\Wolke\Entity;
use BlitzPHP\Wolke\SoftDeletes;

#[ObservedBy(UserObserver::class)]
class User extends Entity
{
    use SoftDeletes;

    protected array $fillable = ['name', 'active'];
    protected array $casts    = ['active' => AsIntBool::class];

    public function posts()
    {
        return $this->hasMany(Post::class);
    }
}
```
- Génération : `php klinge make:entity User` et `php klinge make:observer UserObserver`.
- Inspection : `php klinge entity:show`.
