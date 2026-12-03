## Inertia.js (`blitz-php/inertia`)

- **Initialisation** : `php klinge inertia:init` publie `app/Config/inertia.php` et crée `app/Middlewares/Inertia.php` étendant `BlitzPHP\Inertia\Middleware` (enregistré dans `globals` dans `app/Config/middlewares.php`).
- **Middleware** : définissez `protected string $rootView = 'app';` et partagez des closures paresseuses dans `share(ServerRequestInterface $request): array`.
- **Vue racine (`app/Views/app.php`)** : affichez le head et le conteneur via `<?= inertia()->head($page) ?>` et `<?= inertia()->app($page) ?>`.
- **Contrôleurs** : retournez `inertia('Module/Page', ['prop' => $value])` ou `inertia_location($url)`.
- **Pattern hybride Inertia + AJAX** : lorsqu'une même route sert la page et un datatable asynchrone, testez `$this->request->hasHeader('X-Inertia') || ! $this->request->ajax()` avant de choisir entre `inertia(...)` et JSON.
- Les redirections sur `PUT`/`PATCH`/`DELETE` sont automatiquement converties en `303 See Other` par `BlitzPHP\Inertia\Middleware`.
