## Glide Image Manipulation (`dimtrovich/blitzphp-glide`)

- Helper: `glide(?string $path = null, ?int $w = null, ?int $h = null, array $params = [])` generates signed/unsigned transformation URLs.
- Middleware: `Dimtrovich\BlitzPHP\Glide\Middlewares\GlideMiddleware` extends `BlitzPHP\Middlewares\FileViewer` and caches rendered variants in `.cache` on the configured disk.
- Config: `app/Config/glide.php` (`path`, `base_url`, `security.secure`, `security.key` — falls back to `config('encryption.key')`, `allowed_params`, `cache_time`).
