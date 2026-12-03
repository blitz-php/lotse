# Database Models & Query Builder Reference

## Connections (`app/Config/database.php`)

Retrieve connections anywhere:
```php
$db       = service('database');            // active default connection
$db       = db();                           // helper alias
$sqliteDb = service('database', 'sqlite');  // named connection group
```
Supported drivers: `mysql`, `pgsql`/`postgre`/`postgresql`, `sqlite`.

## `BlitzPHP\Database\Model` Operations

```php
$model = model(UserModel::class);

// Reads
$one     = $model->find(42);
$many    = $model->find([1, 2, 3]);
$all     = $model->findAll();
$first   = $model->where('email', $email)->first();
$trashed = $model->withDeleted()->find(42);
$onlyDel = $model->onlyDeleted()->findAll();

// Pagination
$page = $model->where('active', 1)->paginate(25);

// Writes (protected by $fillable)
$id = $model->insert(['name' => 'Ada', 'email' => 'ada@example.com']);
$model->update($id, ['name' => 'Ada Lovelace']);
$model->save(['id' => $id, 'name' => 'Ada L.']); // insert if PK absent, update if present
$model->delete($id);                             // soft-delete if $useSoftDeletes = true
$model->delete($id, purge: true);                // hard-delete
```

## Query Builder (`db()->table(...)`)

```php
$builder = db()->table('orders o');

$rows = $builder
    ->select('o.id, o.reference, o.total, u.name AS customer_name')
    ->join('users u', 'u.id = o.user_id', 'inner')
    ->where('o.status', 'paid')
    ->where('o.deleted_at IS NULL')
    ->groupStart()
        ->like('o.reference', $term)
        ->orLike('u.name', $term)
    ->groupEnd()
    ->orderBy('o.created_at', 'DESC')
    ->limit(20, 0)
    ->all();
```

### Aggregations & Raw Queries
```php
$count = db()->table('orders')->where('status', 'paid')->count();

$stats = db()->query(
    'SELECT DATE(created_at) AS day, SUM(total) AS revenue FROM orders WHERE status = ? GROUP BY day',
    ['paid'],
)->resultArray();
```
- `Result::resultArray()` returns associative arrays.
- `Result::resultObject()` returns `stdClass` objects.
- `Result::first()` returns a single row.

## Transactions

```php
// Automatic commit/rollback
db()->transaction(static function () use ($orderId): void {
    // all queries succeed or all roll back
});

// Manual control
$db = service('database');
$db->beginTransaction();
try {
    // ...
    $db->commit();
} catch (Throwable $e) {
    $db->rollback();
    throw $e;
}
```
