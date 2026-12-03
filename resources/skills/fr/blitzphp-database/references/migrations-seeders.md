# Référence Migrations & Seeders

## Créer et exécuter les migrations

```bash
php klinge make:migration CreateOrdersTable
php klinge migrate
php klinge migrate --namespace="MyApp\\Billing"
php klinge migrate:status
php klinge migrate:rollback
php klinge migrate:refresh
```

## `BlitzPHP\Database\Migration\Migration` & `Structure`

Notez que les closures passées à `$this->create()` et `$this->modify()` doivent retourner `$table` :

```php
<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use BlitzPHP\Database\Migration\Migration;
use BlitzPHP\Database\Migration\Structure;

class CreateOrdersTable extends Migration
{
    public function up(): void
    {
        $this->create('orders', static function (Structure $table): Structure {
            $table->id();
            $table->string('reference', 64)->unique();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->decimal('total', 12, 2)->default(0);
            $table->string('status', 32)->default('pending')->index();
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();

            return $table;
        });
    }

    public function down(): void
    {
        $this->dropIfExists('orders');
    }
}
```

### Modifier une table existante
```php
public function up(): void
{
    $this->modify('orders', static function (Structure $table): Structure {
        $table->string('currency', 3)->default('XAF')->after('total');

        return $table;
    });
}
```

### Connexions secondaires & Migrations conditionnelles
- Surchargez `protected function useConnection(): string { return 'sqlite'; }` pour cibler une connexion secondaire.
- Surchargez `public function shouldRun(): bool` pour conditionner l'exécution.

## Seeders (`app/Database/Seeds/`)

```php
<?php

declare(strict_types=1);

namespace App\Database\Seeds;

use BlitzPHP\Database\Seeder\Seeder;

class CountrySeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RegionSeeder::class);
        $this->db->table('countries')->insertBatch([
            ['code' => 'CM', 'name' => 'Cameroun'],
            ['code' => 'FR', 'name' => 'France'],
        ]);
    }
}
```
Exécution : `php klinge db:seed CountrySeeder`.
