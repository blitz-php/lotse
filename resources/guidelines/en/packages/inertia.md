## Inertia.js (`blitz-php/inertia`)

- **Setup**: `php klinge inertia:init` publishes `app/Config/inertia.php` and creates `app/Middlewares/Inertia.php` extending `BlitzPHP\Inertia\Middleware` (registered in `globals` in `app/Config/middlewares.php`).
- **Middleware**: Set `protected string $rootView = 'app';` and share lazy closures in `share(ServerRequestInterface $request): array` (e.g. `'user' => fn () => auth()->user()`, `'flash' => fn () => session()->getFlashdata()`).
- **Root View (`app/Views/app.php`)**: Render head and app container using `<?= inertia()->head($page) ?>` and `<?= inertia()->app($page) ?>`.
- **Controllers**: Return `inertia('Module/Page', ['prop' => $value])` or `inertia_location($url)` for external/version-mismatch redirects.
- **Hybrid Inertia + AJAX pattern**: When the same route powers both page navigation and async datatables, check `$this->request->hasHeader('X-Inertia') || ! $this->request->ajax()` before returning `inertia(...)` vs JSON.
- Note: PUT/PATCH/DELETE redirects are automatically converted to `303 See Other` by `BlitzPHP\Inertia\Middleware`.
