---
name: blitzphp-database
description: Persistance avec blitz-php/database — repositories Database\Model, helper model(), Query Builder (BaseBuilder), BaseConnection::query() paramétré, groupes multi-connexions, transactions, Migrations (Migration + Structure) et Seeders. S'active sur "Database\Model", "model()", "Query Builder", "migrate", "Migration", "Structure", "db()" ou "Seeder".
version: 2.0.0
---

# BlitzPHP Base de données — Modèles, Query Builder & Migrations

`blitz-php/database` fournit la couche d'accès aux données inspirée de CodeIgniter 4 : repositories **`BlitzPHP\Database\Model`** (`app/Models/`), **Query Builder** fluide, gestion multi-connexions (`MySQL`, `Postgre`, `SQLite`), transactions et **Migrations**.

> **Distinction essentielle** : Lorsque `blitz-php/wolke` est installé, `app/Models/` (`BlitzPHP\Database\Model`) gère les repositories Query Builder (agrégations, rapports, CRUD léger), tandis que `app/Entities/` (`BlitzPHP\Wolke\Entity`) gère l'ORM ActiveRecord (voir `blitzphp-wolke`).

> **Skills associés** : `blitzphp-wolke` pour l'ORM ActiveRecord, `blitzphp-core` pour les services & la configuration.

## Documents de référence

| Référence | Quand la lire |
|---|---|
| `references/models-and-query-builder.md` | `BlitzPHP\Database\Model`, `model()`, Query Builder (jointures, groupes, agrégats), transactions |
| `references/migrations-seeders.md` | `Migration`, `Structure`, clés étrangères, migrations multi-connexions, `Seeder` |

---

## Règles essentielles (avec justification)

1. **Instanciez toujours les modèles DB via `model(MonModele::class)`** — met l'instance en cache et injecte le bon groupe de connexion.
2. **Utilisez toujours le Query Builder ou des paramètres liés (`?`)** — ne concaténez jamais de variables dans les requêtes SQL passées à `query()`.
3. **Encadrez les écritures multi-tables dans `db()->transaction(...)`** — garantit un rollback automatique en cas d'exception.
4. **N'appelez jamais `BaseConnection::select()`** — `select()` appartient au Query Builder (`db()->table('users')->select(...)`), tandis que `BaseConnection::query($sql, $bindings)` exécute du SQL brut paramétré.
5. **Supprimez les clés étrangères avant les tables parentes dans `Migration::down()`** — évite les erreurs de contrainte lors de `migrate:rollback`.

---

## Aide-mémoire rapide

### Repository Model (`app/Models/OrderModel.php`)
```php
<?php

declare(strict_types=1);

namespace App\Models;

use BlitzPHP\Database\Model;
use stdClass;

class OrderModel extends Model
{
    protected string $table        = 'orders';
    protected string $primaryKey   = 'id';
    protected string $returnType   = stdClass::class; // ou 'object' / 'array'
    protected bool $useTimestamps  = true;
    protected bool $useSoftDeletes = true;
    protected array $fillable      = ['user_id', 'reference', 'total', 'status'];

    /**
     * Groupe de connexion secondaire optionnel (ex: 'sqlite').
     */
    protected ?string $group = null;
}
```

### Utilisation de `model()`, Query Builder & Transactions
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

## Quand y recourir

- **Caches/journaux temporaires à fort débit** (ex. sessions de checkout temporaires) : configurez un groupe `'sqlite'` dans `app/Config/database.php` et déclarez `protected ?string $group = 'sqlite';` sur le Model et `useConnection(): string` sur sa Migration.
- **Introspection de schéma** : `db()->listTables()`, `db()->getColumnData($table)`, `db()->getIndexData($table)`, `db()->getForeignKeyData($table)` (exposés en direct par l'outil MCP `database-schema` de Lotse).

---

## ❌ Anti-patterns

- ❌ Mélanger les méthodes de `Wolke\Entity` (`hasMany()`, `belongsTo()`, `with()`) dans un `BlitzPHP\Database\Model`.
- ❌ Appeler `db()->select(...)` directement sur `BaseConnection` au lieu de `db()->table('...')->select(...)`.
- ❌ Modifier le schéma SQL à la main sans créer de migration via `php klinge make:migration`.
- ❌ Passer `$request->all()` brut à `$model->insert(...)` sans filtrer ni définir `$fillable`.
- ❌ Créer deux migrations avec le même horodatage.
