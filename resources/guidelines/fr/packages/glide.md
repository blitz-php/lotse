## Traitement d'images Glide (`dimtrovich/blitzphp-glide`)

- Helper : `glide(?string $path = null, ?int $w = null, ?int $h = null, array $params = [])` génère les URLs de transformation (signées ou non).
- Middleware : `Dimtrovich\BlitzPHP\Glide\Middlewares\GlideMiddleware` étend `BlitzPHP\Middlewares\FileViewer` et met en cache les variantes dans `.cache`.
- Configuration : `app/Config/glide.php` (`path`, `base_url`, `security.secure`, `security.key` — repli sur `config('encryption.key')`, `allowed_params`, `cache_time`).
