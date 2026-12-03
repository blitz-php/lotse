# Base de données, Migrations & Modèles (`blitz-php/database`)

## Connexions & Query Builder
- Récupérez une connexion via `service('database', $group)` ou `db($group)`.
- Groupes de connexions (`default`, `sqlite`, `testing`, etc.) configurés dans `app/Config/database.php`.
- SQL brut : `$db->query('SELECT * FROM users WHERE id = ?', [$id])->resultArray()` (`BaseConnection` expose `query()`, tandis que `select()` appartient au Query Builder `$db->table('users')->select(...)`).
- Métadonnées de schéma : `$db->listTables()`, `$db->getColumnData($table)`, `$db->getIndexData($table)`, `$db->getForeignKeyData($table)`.

## Modèles Database (`BlitzPHP\Database\Model`)
Les modèles repositories vivent dans `app/Models/` et s'instancie via `model(OrderModel::class)`.
```php
class OrderModel extends Model
{
    protected string $table = 'orders';
    protected array $fillable = ['user_id', 'total', 'status'];
    protected bool $useTimestamps = true;
    protected bool $useSoftDeletes = true;
}
```
Utilisez `protected ?string $group = 'sqlite';` pour cibler une connexion secondaire.

## Transactions & Migrations
- `db()->transaction(function () { ... });`
- Commandes : `php klinge make:migration CreateOrdersTable`, `php klinge migrate`, `php klinge migrate:status`, `php klinge migrate:rollback`, `php klinge db:seed`.
