## Base de données, Modèles & Migrations (`blitz-php/database`)

### Modèles vs Entités (double pattern)
- **`app/Models/` (`BlitzPHP\Database\Model`)** : modèles basés sur le Query Builder pour le CRUD léger, les agrégations, les statistiques et les connexions secondaires (`protected ?string $group = 'sqlite';`). Instanciation via `model(MyModel::class)`.
- **`app/Entities/` (`BlitzPHP\Wolke\Entity`)** : entités ActiveRecord ORM (relations, casts, `SoftDeletes`, observers) lorsque `blitz-php/wolke` est installé.
- Ne mélangez jamais les API de `Database\Model` et de `Wolke\Entity` dans une même classe.

### Connexions, Query Builder & Transactions
- Récupérez une connexion via `service('database', $group)` ou `db($group)`.
- `BaseConnection::query(string $sql, array $bindings = []): ResultInterface` (`select()` appartient au Query Builder `$db->table('...')->select(...)`, pas à `BaseConnection`).
- Encadrez les mutations multi-tables dans une transaction :
  ```php
  db()->transaction(function () {
      // opérations atomiques
  });
  ```

### Migrations & Seeders
- Générez avec `php klinge make:migration CreateExampleTable`, exécutez avec `php klinge migrate`, vérifiez avec `php klinge migrate:status`, annulez avec `php klinge migrate:rollback`.
- Seeders dans `app/Database/Seeds/` exécutés via `php klinge db:seed`.
