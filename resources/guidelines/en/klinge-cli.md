## Klinge CLI (`php klinge`)

- List commands with `php klinge` or via Lotse's `list-klinge-commands` MCP tool.
- Built-in generators and diagnostics:
  - `php klinge about`, `php klinge route:list`, `php klinge config:list`, `php klinge config:publish`, `php klinge config:sync`, `php klinge publish`
  - `php klinge make:controller`, `make:model`, `make:migration`, `make:validation`, `make:middleware`, `make:command`, `make:mail`, `make:component`, `make:scaffold`
- Custom commands extend `BlitzPHP\Cli\Console\Command` (placed in `Commands/`):
  - Define `protected string $group`, `$name`, `$description`, `$arguments`, `$options`.
  - Implement `public function handle()`.
  - Use `$this->argument(...)`, `$this->option(...)`, `$this->confirm(...)`, `$this->choice(...)`, `$this->choices(...)`, `$this->ask(...)`, `$this->info(...)`, `$this->success(...)`, `$this->warn(...)`, `$this->error(...)`.
  - Set `protected bool $suppress = true;` for machine-readable commands (such as `lotse:mcp`).
