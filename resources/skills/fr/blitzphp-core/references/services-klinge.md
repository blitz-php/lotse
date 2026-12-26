# Référence Services, Configuration & CLI Klinge

## Conteneur & Services

```php
// Service partagé (singleton par requête)
$cache      = service('cache');
$logger     = service('logger');
$translator = service('translator');

// Instance fraîche non partagée
$http = single_service('httpclient', 'https://api.example.com');

// Résolution via PHP-DI (autowiring constructeur)
$paymentService = container(PaymentService::class);
```

Déclarez vos services personnalisés dans `app/Config/Services.php` (étendant `BlitzPHP\Container\Services`) ou vos liaisons DI dans `app/Providers/` (`AbstractProvider`).

## Configuration (`config()`)

Les configurations BlitzPHP sont des **tableaux PHP** validés par `Nette\Schema` (et non des classes CI4) :
- Lecture sécurisée : `config('app.timezone', 'UTC')`.
- Modification à chaud : `config(['app.locale' => 'fr'])`.
- **Attention** : appeler `config('cle.inexistante')` avec **1 seul argument** lève `BlitzPHP\Exceptions\ConfigException` !

## Helpers de chemins & d'assets

- Chemins : `root_path()`, `base_path()`, `app_path()`, `config_path()`, `storage_path()`, `public_path()`, `view_path()`, `layout_path()`, `resource_path()`, `lang_path()`, `cache_path()`.
- Assets : `css_url('app')`, `js_url('app')`, `lib_css_url(...)`, `lib_js_url(...)`, `web_url('img/logo.png')`.

## CLI Klinge (`php klinge`)

### Générateurs & Inspection intégrés
```bash
php klinge                      # Liste des commandes
php klinge about                # Résumé environnement, cache & pilotes
php klinge route:list           # Tableau des routes enregistrées
php klinge config:list          # Configurations publiées vs packages
php klinge config:publish       # Publier la config d'un package dans app/Config/
php klinge config:sync --list   # Vérifier les nouvelles clés des configs publiées
php klinge config:sync <name>   # Synchroniser les clés manquantes dans app/Config/<name>.php
php klinge publish              # Exécuter les Publishers d'un package

php klinge make:controller UsersController
php klinge make:model UserModel
php klinge make:validation StoreUserValidation
php klinge make:middleware TenantMiddleware
php klinge make:migration CreateUsersTable
php klinge make:command SyncInvoicesCommand
php klinge make:mail WelcomeMail
php klinge make:component Alert
```

### Créer une commande Klinge (`app/Commands/SyncInvoicesCommand.php`)
```php
<?php

declare(strict_types=1);

namespace App\Commands;

use BlitzPHP\Cli\Console\Command;

class SyncInvoicesCommand extends Command
{
    protected string $group       = 'Facturation';
    protected string $name        = 'billing:sync';
    protected string $description = 'Synchronise les factures en attente.';
    protected array $arguments    = ['date' => ['Date cible (YYYY-MM-DD)', '']];
    protected array $options      = ['--dry-run' => ['Simuler sans écriture en base']];

    public function handle(): int
    {
        $dryRun = (bool) $this->option('dry-run', false);
        $this->info('Démarrage de la synchronisation...');
        if (! $dryRun && ! $this->confirm('Poursuivre les mises à jour en base ?', 'y')) {
            return EXIT_SUCCESS;
        }
        $this->success('Terminé.');

        return EXIT_SUCCESS;
    }
}
```
Définissez `protected bool $suppress = true;` pour toute commande destinée à être parsée par une machine (ex. `lotse:mcp`).
