# SPA Vite Configuration, Vue/TS Client & Glide Reference

## Split SPA Routing (`app/Config/routing.php` & `app/Routes/`)

```php
// app/Routes/api.php
use BlitzPHP\Facades\Route;

Route::prefix('api')->middleware('api')->namespace('App\Controllers\Api')->group(function (): void {
    Route::get('health', 'HealthController::index');
    // ...
});
```

```php
// app/Routes/web.php
use BlitzPHP\Facades\Route;

Route::get('/', 'HomeController::index')->name('spa.home');
Route::get('/(:any)', 'HomeController::index');
```

## Vite Config (`vite.config.ts`)
Align `outDir` with your `WEBROOT` (`./public/` or `./dist/`):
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

## Manual Vite Helpers (`src/Helpers/vite.php`)
If `VITE_AUTO_INJECTING=false`, load `helper('vite')` and use `viteTags('css')` / `viteTags('js')`.

## Frontend Axios Unwrapping (`src/services/api.ts`)
BlitzPHP `RestController` wraps data inside `result` (or `data`):
```ts
export function unwrap<T>(payload: { result?: T; data?: T }): T {
    return (payload.result ?? payload.data) as T;
}
```

---

## Glide Image Manipulation (`dimtrovich/blitzphp-glide`)

- **Helper**:
  ```php
  <img src="<?= glide('avatars/user-1.jpg', w: 200, h: 200, params: ['fit' => 'crop']) ?>" alt="Avatar">
  ```
- **Middleware**: `Dimtrovich\BlitzPHP\Glide\Middlewares\GlideMiddleware` extends `BlitzPHP\Middlewares\FileViewer`.
  - Serves original file if no `allowed_params` exist in query string; otherwise renders & caches manipulated variants in `.cache` on the configured disk.
- **Config (`app/Config/glide.php`)**: `path`, `base_url`, `security.secure` (falls back to `config('encryption.key')` if `security.key` is `null`), `allowed_params`, `cache_time`.
