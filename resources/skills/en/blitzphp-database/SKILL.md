---
name: blitzphp-database
description: Persistence with blitz-php/database — Database\Model repositories, model() helper, Query Builder (BaseBuilder), BaseConnection::query() with bindings, multi-connection groups, transactions, Migrations (Migration + Structure), and Seeders. Activates on mentions of "Database\Model", "model()", "Query Builder", "migrate", "Migration", "Structure", "db()", or "Seeder".
version: 2.0.0
---

# BlitzPHP Database — Models, Query Builder & Migrations

`blitz-php/database` provides BlitzPHP's CodeIgniter 4-inspired data layer: **`BlitzPHP\Database\Model`** repositories (`app/Models/`), a fluent **Query Builder**, multi-connection management (`MySQL`, `Postgre`, `SQLite`), transactions, and schema **Migrations**.

> **Important distinction**: When `blitz-php/wolke` is also installed, `app/Models/` (`BlitzPHP\Database\Model`) are Query-Builder repositories for aggregations, reporting, and lightweight CRUD, while `app/Entities/` (`BlitzPHP\Wolke\Entity`) handle ActiveRecord relationships and casts (see `blitzphp-wolke`).

> **Related skills**: `blitzphp-wolke` for ActiveRecord ORM, `blitzphp-core` for services & config.

## Reference Documents

| Reference | When to read |
|---|---|
| `references/models-and-query-builder.md` | `BlitzPHP\Database\Model`, `model()` helper, Query Builder joins/groups/aggregates, transactions |
| `references/migrations-seeders.md` | `Migration`, `Structure` column builders, foreign keys, multi-connection migrations, `Seeder` |

---

## Core Rules (With Reasons)

1. **Always instantiate database models via `model(MyModel::class)`** — caches shared instances and injects the proper connection group automatically.
2. **Use Query Builder or bound parameters (`?`) for all queries** — never concatenate variables into raw SQL strings passed to `query()`.
3. **Wrap multi-table writes in `db()->transaction(...)`** — guarantees automatic rollback if any step throws an exception.
4. **Never call `BaseConnection::select()`** — `select()` is on the Query Builder (`db()->table('users')->select(...)`), while `BaseConnection::query($sql, $bindings)` executes raw parameterized SQL.
5. **Drop foreign keys before dropping tables in `Migration::down()`** — prevents MySQL/PostgreSQL constraint errors during `migrate:rollback`.

---

## Quick Reference

### Model Repository (`app/Models/OrderModel.php`)
```php
<?php

declare(strict_types=1);

namespace App\Models;

use BlitzPHP\Database\Model;
use stdClass;

class OrderModel extends Model
{
    protected string $table          = 'orders';
    protected string $primaryKey     = 'id';
    protected string $returnType     = stdClass::class; // or 'object' / 'array'
    protected bool $useTimestamps    = true;
    protected bool $useSoftDeletes   = true;
    protected array $fillable        = ['user_id', 'reference', 'total', 'status'];

    /**
     * Secondary connection group (optional, e.g. 'sqlite').
     */
    protected ?string $group = null;
}
```

### Using `model()`, Query Builder & Transactions
```php
$orders = model(OrderModel::class);
$order  = $orders->find($id);
$paid   = $orders->where('status', 'paid')->orderBy('created_at', 'DESC')->paginate(20);

db()->transaction(static function () use ($orders, $id): void {
    $orders->update($id, ['status' => 'completed']);
    db()->table('audit_logs')->insert(['action' => 'order.completed', 'target_id' => $id]);
});
```

---

## Reach for These When the Situation Calls For It

- **High-throughput temporary/local caches or edge logs** (e.g., temporary checkout sessions): define a secondary `'sqlite'` connection group in `app/Config/database.php` and set `protected ?string $group = 'sqlite';` on the dedicated Model and `useConnection(): string` on its Migration.
- **Database introspection**: `db()->listTables()`, `db()->getColumnData($table)`, `db()->getIndexData($table)`, `db()->getForeignKeyData($table)` (exposed live through Lotse's `database-schema` MCP tool).

---

## ❌ Anti-Patterns

- ❌ Mixing `Wolke\Entity` methods (`hasMany()`, `belongsTo()`, `with()`) inside a `BlitzPHP\Database\Model`.
- ❌ Calling `db()->select(...)` directly on `BaseConnection` instead of `db()->table('...')->select(...)`.
- ❌ Modifying database schema manually instead of generating a migration with `php klinge make:migration`.
- ❌ Ignoring `$fillable` / passing raw `$request->all()` directly into `$model->insert(...)`.
- ❌ Leaving multiple migrations with identical timestamps.
