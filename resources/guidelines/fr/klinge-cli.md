## CLI Klinge (`php klinge`)

- Listez les commandes via `php klinge` ou via l'outil MCP `list-klinge-commands`.
- Générateurs et diagnostics intégrés :
  - `php klinge about`, `php klinge route:list`, `php klinge config:list`, `php klinge config:publish`, `php klinge config:sync`, `php klinge publish`
  - `php klinge make:controller`, `make:model`, `make:migration`, `make:validation`, `make:middleware`, `make:command`, `make:mail`, `make:component`, `make:scaffold`
- Les commandes personnalisées étendent `BlitzPHP\Cli\Console\Command` (placées dans `Commands/`) :
  - Définissez `protected string $group`, `$name`, `$description`, `$arguments`, `$options`.
  - Implémentez `public function handle()`.
  - Utilisez `$this->argument(...)`, `$this->option(...)`, `$this->confirm(...)`, `$this->choice(...)`, `$this->choices(...)`, `$this->ask(...)`, `$this->info(...)`, `$this->success(...)`, `$this->warn(...)`, `$this->error(...)`.
  - Définissez `protected bool $suppress = true;` pour les commandes machine (ex: `lotse:mcp`).
