## Database, Models & Migrations (`blitz-php/database`)

### Models vs Entities (Dual Persistence Pattern)
- **`app/Models/` (`BlitzPHP\Database\Model`)**: Query-Builder-backed models for lightweight CRUD, aggregations, reporting, atomic updates, and secondary database connections (`protected ?string $group = 'sqlite';`). Instantiate via `model(MyModel::class)`.
- **`app/Entities/` (`BlitzPHP\Wolke\Entity`)**: ActiveRecord ORM entities with relationships, casts, `SoftDeletes`, and observers (when `blitz-php/wolke` is installed).
- Do not mix up `Database\Model` methods with `Wolke\Entity` methods inside the same class.

### Connections, Query Builder & Transactions
- Retrieve connections via `service('database', $group)` or `db($group)`.
- `BaseConnection::query(string $sql, array $bindings = []): ResultInterface` (note: `select()` is on Query Builder `$db->table('...')->select(...)`, NOT directly on `BaseConnection`).
- Wrap multi-step mutations in transactions:
  ```php
  db()->transaction(function () {
      // atomic operations
  });
  ```

### Migrations & Seeders
- Generate migrations with `php klinge make:migration CreateExampleTable`, run with `php klinge migrate`, check status with `php klinge migrate:status`, rollback with `php klinge migrate:rollback`.
- Seeders live in `app/Database/Seeds/` and run via `php klinge db:seed`.
