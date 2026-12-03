---
name: blitzphp-database-wolke
description: Persistence in BlitzPHP using blitz-php/database (Query Builder, Model, Migrations, Transactions) and blitz-php/wolke (ActiveRecord Entity, relations, casts, SoftDeletes, observers).
---

# BlitzPHP Database & Wolke ORM

## Choosing Between `Database\Model` and `Wolke\Entity`
- **`Models/` (`BlitzPHP\Database\Model`)**: Query-Builder repositories, reporting queries, aggregations, secondary connections (`protected ?string $group = 'sqlite';`). Instantiate via `model(MyModel::class)`.
- **`Entities/` (`BlitzPHP\Wolke\Entity`)**: ActiveRecord ORM with relationships, casts, `SoftDeletes`, and observers. Never import `Illuminate\Database\Eloquent\*`.

## Query Builder & Transactions (`blitz-php/database`)
```php
$rows = db()->table('orders')
    ->select('id, status, total')
    ->where('status', 'paid')
    ->orderBy('created_at', 'DESC')
    ->limit(20)
    ->all();

db()->transaction(function (): void {
    // atomic writes
});
```
Note: `BaseConnection::query($sql, $bindings)` executes raw parameterized SQL; `select()` belongs to Query Builder (`$db->table(...)`), not `BaseConnection`.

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
- Generate with `php klinge make:entity User` and `php klinge make:observer UserObserver`.
- Observers in `app/Observers/` annotated with `#[Observe(User::class)]` are auto-registered at `app:init`.
- Inspect entity attributes & relations with `php klinge entity:show`.
