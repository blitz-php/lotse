# Configuration Vite SPA, Client Vue/TS & Glide

## Routage SPA séparé (`app/Config/routing.php` & `app/Routes/`)

```php
// app/Routes/api.php
use BlitzPHP\Facades\Route;

Route::prefix('api')->middleware('api')->namespace('App\Controllers\Api')->group(function (): void {
    Route::get('health', 'HealthController::index');
});
```

```php
// app/Routes/web.php
use BlitzPHP\Facades\Route;

Route::get('/', 'HomeController::index')->name('spa.home');
Route::get('/(:any)', 'HomeController::index');
```

## Configuration Vite (`vite.config.ts`)
Alignez `outDir` avec votre `WEBROOT` (`./public/` ou `./dist/`) :
```ts
import { defineConfig } from 'vite';
import vue from '@vitejs/plugin-vue';

export default defineConfig({
    plugins: [vue()],
    build: {
        outDir: './public/',
        assetsDir: process.env.VITE_BUILD_DIR || 'build',
        emptyOutDir: false,
        manifest: true,
        rollupOptions: {
            input: `./${process.env.VITE_RESOURCES_DIR || 'src'}/${process.env.VITE_ENTRY_FILE || 'main.ts'}`,
        },
    },
    server: {
        port: Number(process.env.VITE_PORT || 5173),
        strictPort: true,
    },
});
```

## Helpers Vite manuels (`src/Helpers/vite.php`)
Si `VITE_AUTO_INJECTING=false`, chargez `helper('vite')` et utilisez `viteTags('css')` / `viteTags('js')`.

## Extraction Axios (`src/services/api.ts`)
`RestController` encapsule la charge utile dans `result` (ou `data`) :
```ts
export function unwrap<T>(payload: { result?: T; data?: T }): T {
    return (payload.result ?? payload.data) as T;
}
```

---

## Traitement d'images Glide (`dimtrovich/blitzphp-glide`)

- **Helper** :
  ```php
  <img src="<?= glide('avatars/user-1.jpg', w: 200, h: 200, params: ['fit' => 'crop']) ?>" alt="Avatar">
  ```
- **Middleware** : `Dimtrovich\BlitzPHP\Glide\Middlewares\GlideMiddleware` étend `BlitzPHP\Middlewares\FileViewer`.
  - Sert le fichier original si aucun `allowed_params` n'est présent dans la query string ; sinon génère et met en cache la variante dans `.cache`.
- **Configuration (`app/Config/glide.php`)** : `path`, `base_url`, `security.secure` (repli sur `config('encryption.key')` si `security.key` est `null`), `allowed_params`, `cache_time`.
