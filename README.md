# BlitzPHP Lotse (`blitz-php/lotse`)

> **Lotse** (*pilote / guide* en allemand) est l'assistant de développement agentique officiel pour **BlitzPHP** (`^1.0.14-rc`, PHP `^8.2`), conçu sur le modèle de Laravel Boost : léger, sans dépendance lourde, bilingue (`en` / `fr`) et natif BlitzPHP.

## Fonctionnalités

1. **Serveur MCP local pur PHP (`php klinge lotse:mcp --no-header`)** : 14 outils d'introspection live via JSON-RPC 2.0 `stdio`.
2. **Générateur de guidelines intelligentes** : détecte automatiquement votre stack (`standard`, `modular`, `ddd`, `wolke`, `schild`, `vollmacht`, `inertia`, `htmx`, `vite`, `queue`, `tasks`, `parametres`, `http-client`, `socialite`, `glide`, `kahlan`) et injecte les règles exactes entre marqueurs `<blitz-lotse-guidelines>` sans jamais écraser vos propres instructions.
3. **Agent Skills modulaires (EN & FR)** : 15 skills complets (`SKILL.md` détaillés + 33 guides approfondis dans `references/*.md` par langue, couvrant l'intégralité des chapitres `docs/fr/index.json`), inspirés des meilleurs skills CodeIgniter 4 et Laravel et 100 % fidèles aux APIs BlitzPHP :
   - `blitzphp-core` *(8 références : routing, controllers-http, middlewares, views-localization multi-moteurs, services-klinge, container-facades-contracts, deployment-and-apps, gotchas + comparatif Laravel/CI4)*
   - `blitzphp-advanced` *(2 références : architecture `modules/` & `domain/`, `Config\Registrar` / `AbstractProvider` / `Publisher`)*
   - `blitzphp-api` *(3 références : `RestController`, `DataValidation` & `Resource`, CORS/throttling/webhooks HMAC)*
   - `blitzphp-database` *(2 références : `Database\Model` & Query Builder, `Migration` + `Structure` & `Seeder`)*
   - `blitzphp-wolke` *(2 références : relations & builders, casts/observers/SoftDeletes)*
   - `blitzphp-schild` *(2 références : configuration & `auth_identities`, authenticators/middlewares/2FA)*
   - `blitzphp-vollmacht` *(1 référence : grants OAuth2, scopes, CLI & `Vollmacht::actingAs()`)*
   - `blitzphp-jobs-tasks` *(2 références : `Queue\Job` + `Tasks\Scheduler`, `Parametres` / `HttpClient` / `Socialite`)*
   - `blitzphp-infrastructure` *(5 références : Événements, Stockage `Storage`/Flysystem, Emails `Mail`/`Mailable`, Cache PSR-16 & Session, Journalisation Monolog / Exceptions Whoops / Négociation de contenu)*
   - `blitzphp-security` *(2 références : Chiffrement `OpenSSL`/`Sodium` & Hashage `Bcrypt`/`Argon2`, CSRF / CORS / `Csp` nonces / `EncryptCookies` / `SecureHeaders` / `ForceHTTPS`)*
   - `blitzphp-utilities` *(2 références : `Arr`, `Collection`, `Date`, `Text`, `Uuid`, `Inflector`, `Formatter`, `Timer`, et tous les modules `helper()` + constantes)*
   - `blitzphp-inertia` *(1 référence : Vue 3, `dimtrovich/zygot`, pattern hybride Inertia+AJAX)*
   - `blitzphp-htmx` *(1 référence : layouts `$isHTMXRequest`, modales, `hx-swap-oob`)*
   - `blitzphp-vite-vue` *(1 référence : Vite HMR/manifest, SPA Vue/TS & `blitzphp-glide`)*
   - `blitzphp-testing` *(1 référence : Kahlan BDD, PHPStan & `blitz-php/coding-standard`)*
4. **Multi-agents natif** : supporte **Antigravity**, **GitHub Copilot (VS Code)**, **Claude Code**, **Cursor**, **OpenAI Codex**, **Windsurf** et **JetBrains Junie**.

## Installation

```bash
composer require blitz-php/lotse --dev
php klinge lotse:install
```

Options disponibles :

```bash
php klinge lotse:install --lang=fr --agents=antigravity,copilot,claude,cursor,codex
php klinge lotse:update
php klinge lotse:skills list
php klinge lotse:skills sync --all
```

Astuce : ajoutez `"@php klinge lotse:update --no-header"` dans `scripts.post-update-cmd` de votre `composer.json`.

## Outils MCP inclus (14)

- `application-info` — Versions PHP/BlitzPHP, architecture (`standard`/`modular`/`ddd`), packages, modèles & entités.
- `list-routes` — Routes enregistrées, méthodes, noms, handlers et middlewares.
- `database-connections` — Connexions configurées (sans exposer les mots de passe).
- `database-schema` — Tables, colonnes, index, clés étrangères et comptages optionnels.
- `database-query` — Requêtes SQL **strictement en lecture seule** (`SELECT`, `SHOW`, `DESCRIBE`, `EXPLAIN`, `PRAGMA`).
- `list-migrations` — Migrations exécutées vs en attente (lecture seule).
- `list-klinge-commands` — Commandes Klinge disponibles avec arguments et options.
- `get-config` — Lecture de configuration avec masquage automatique des secrets (`***REDACTED***`).
- `list-env-vars` — Liste uniquement les **noms** des variables de `.env` / `.env.example` (jamais les valeurs).
- `read-logs` — Lecture des logs Monolog (`storage/logs/`) et extraction de la dernière erreur (`last_error_only`).
- `get-absolute-url` — Résolution d'URL absolue depuis un chemin ou une route nommée.
- `search-docs` — Recherche pondérée dans la documentation Markdown embarquée (`en`/`fr`) avec complément API distante optionnel (`LOTSE_DOCS_API_URL`).
- `list-skills` — Liste des skills intégrés et locaux.
- `tinker` — Exécution PHP locale rapide (désactivée par défaut et strictement bloquée en `production`).

## Personnalisation

- Ajoutez vos propres fichiers `.md` dans `.ai/guidelines/` pour qu'ils soient inclus automatiquement lors de `lotse:install` / `lotse:update`.
- Ajoutez vos propres skills dans `.ai/skills/<nom>/SKILL.md`.
- Publiez la configuration avec `php klinge lotse:install --publish-config` (`app/Config/lotse.php`).
