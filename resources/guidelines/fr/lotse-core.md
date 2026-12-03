## Utilisation des outils MCP BlitzPHP Lotse

- Inspectez toujours l'application réelle avant de supposer sa structure, ses routes, ses tables ou les versions installées :
  - Appelez `application-info` pour connaître la version de PHP, la version de BlitzPHP, l'architecture (`standard`, `modular`, `ddd`), les packages installés et les modèles/entités existants.
  - Appelez `database-schema` avant d'écrire des migrations, modèles, entités Wolke ou requêtes ; utilisez `database-query` uniquement en lecture seule (`SELECT`, `SHOW`, `DESCRIBE`, `EXPLAIN`, `PRAGMA`).
  - Appelez `list-routes` et `list-klinge-commands` pour respecter les endpoints, middlewares et conventions CLI existants.
  - Appelez `search-docs` en cas de doute sur une API BlitzPHP plutôt que d'inventer des méthodes Laravel.
  - Appelez `read-logs` (`last_error_only: true`) pour diagnostiquer les erreurs d'exécution.
- **Conformez-vous aux fichiers voisins** : observez les contrôleurs, validations, modèles/entités et specs existants dans le même module ou domaine avant de créer de nouveaux fichiers.
- **N'ajoutez pas de dépendances ni de dossiers racine** sans accord explicite du développeur.
- **Vérifiez via les tests Kahlan** : écrivez et exécutez `composer test` (`vendor/bin/kahlan`) plutôt que de laisser des scripts temporaires.
