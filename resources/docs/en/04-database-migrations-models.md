# Database, Migrations & Models (`blitz-php/database`)

## Connections & Query Builder
- Retrieve connections via `service('database', $group)` or `db($group)`.
- Connection groups (`default`, `sqlite`, `testing`, etc.) are defined in `app/Config/database.php`.
- Raw SQL: `$db->query('SELECT * FROM users WHERE id = ?', [$id])->resultArray()` (`BaseConnection` has `query()`, while `select()` is on Query Builder `$db->table('users')->select(...)`).
- Schema metadata: `$db->listTables()`, `$db->getColumnData($table)`, `$db->getIndexData($table)`, `$db->getForeignKeyData($table)`.

## Database Models (`BlitzPHP\Database\Model`)
Repository-style models live in `app/Models/` (or module `Models/`) and are instantiated via `model(UserModel::class)`.
```php
class OrderModel extends Model
{
    protected string $table = 'orders';
    protected array $fillable = ['user_id', 'total', 'status'];
    protected bool $useTimestamps = true;
    protected bool $useSoftDeletes = true;
}
```
Use `protected ?string $group = 'sqlite';` when targeting a secondary database connection.

## Transactions & Migrations
- `db()->transaction(function () { ... });`
- Commands: `php klinge make:migration CreateOrdersTable`, `php klinge migrate`, `php klinge migrate:status`, `php klinge migrate:rollback`, `php klinge db:seed`.
