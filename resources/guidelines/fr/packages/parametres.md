## Paramètres persistants (`blitz-php/parametres`)

- **Nom du helper** : utilisez toujours `parametre(...)` (en français, PAS `setting()`).
- **Notation pointée obligatoire** : la clé DOIT contenir au moins un point (`'fichier.cle'`, ex: `'app.site_name'`). Si absente du stockage, repli automatique sur `config($fichier)`.
- **Piège lecture vs écriture** :
  - `parametre('app.foo')` (1 argument) **lit** la valeur.
  - `parametre('app.foo', null)` (2 arguments) **écrit** `null` !
  - Pour lire avec une valeur par défaut : `service('parametres')->get('app.foo', default: 'bar')`.
- Handlers : `FileHandler` (défaut), `JsonHandler`, `DatabaseHandler`, `ArrayHandler`. Nettoyage via `php klinge parametres:clear`.
