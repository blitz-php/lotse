# Référence Modèles Database & Query Builder

## Connexions (`app/Config/database.php`)

```php
$db       = service('database');            // connexion active par défaut
$db       = db();                           // helper global
$sqliteDb = service('database', 'sqlite');  // groupe nommé
```
Pilotes supportés : `mysql`, `pgsql`/`postgre`/`postgresql`, `sqlite`.

## Opérations sur `BlitzPHP\Database\Model`

```php
$model = model(UserModel::class);

// Lectures
$one     = $model->find(42);
$many    = $model->find([1, 2, 3]);
$all     = $model->findAll();
$first   = $model->where('email', $email)->first();
$trashed = $model->withDeleted()->find(42);
$onlyDel = $model->onlyDeleted()->findAll();

// Pagination
$page = $model->where('active', 1)->paginate(25);

// Écritures (protégées par $fillable)
$id = $model->insert(['name' => 'Ada', 'email' => 'ada@example.com']);
$model->update($id, ['name' => 'Ada Lovelace']);
$model->save(['id' => $id, 'name' => 'Ada L.']); // insert si PK absente, update sinon
$model->delete($id);                             // soft-delete si $useSoftDeletes = true
$model->delete($id, purge: true);                // suppression physique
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

### Agrégations & SQL paramétré
```php
$count = db()->table('orders')->where('status', 'paid')->count();

$stats = db()->query(
    'SELECT DATE(created_at) AS day, SUM(total) AS revenue FROM orders WHERE status = ? GROUP BY day',
    ['paid'],
)->resultArray();
```
- `Result::resultArray()` retourne des tableaux associatifs.
- `Result::resultObject()` retourne des objets `stdClass`.
- `Result::first()` retourne une seule ligne.

## Transactions

```php
db()->transaction(static function () use ($orderId): void {
    // toutes les requêtes réussissent ou sont annulées ensemble
});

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
