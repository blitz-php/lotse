## Using BlitzPHP Lotse Tools

- Always inspect the live application before assuming structure, routes, database tables, or package versions:
  - Call `application-info` to verify PHP version, BlitzPHP version, project architecture (`standard`, `modular`, `ddd`), installed ecosystem packages, and existing models/entities.
  - Call `database-schema` before writing migrations, models, Wolke entities, or queries; use `database-query` only for read-only verification (`SELECT`, `SHOW`, `DESCRIBE`, `EXPLAIN`, `PRAGMA`).
  - Call `list-routes` and `list-klinge-commands` to conform to existing endpoints, middleware aliases, and CLI conventions.
  - Call `search-docs` whenever unsure about BlitzPHP syntax or package APIs instead of guessing Laravel methods.
  - Call `read-logs` (`last_error_only: true`) when diagnosing runtime failures.
- **Conform to sibling files**: inspect neighboring controllers, validations, models/entities, and specs in the same module or domain before creating new files.
- **Do not add dependencies or root directories** without explicit developer approval.
- **Verify via Kahlan specs**: write or run `composer test` (`vendor/bin/kahlan`) rather than leaving ad-hoc scratch scripts behind.
