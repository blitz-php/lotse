# Multi-Application Management, Environments & Deployment

## 1. Environments (`ENVIRONMENT`)

- Built-in environments:
  - `production` (default when `ENVIRONMENT` is unset; hides detailed stack traces)
  - `development` (displays detailed Whoops error pages)
  - `testing` (**strictly reserved for automated tests** — never use `testing` for local dev!)
- Configure via `.env` (`ENVIRONMENT = development`), `php klinge env production`, Apache `SetEnv ENVIRONMENT production`, or Nginx `fastcgi_param ENVIRONMENT "production";`.
- Helpers: `environment()`, `on_dev()`, `on_prod()`, `on_test()`.

---

## 2. Managing Multiple Apps / Relocating `app/`

Several BlitzPHP apps can share one `vendor/` directory (or move `app/`):
1. Remove `"App\\": "app"` from `composer.json` `autoload.psr-4` and run `composer dump-autoload`.
2. Update `'app'` and `'composer'` paths in `app/Config/paths.php`.
3. Update `$paths_config_file` in `public/index.php` (and `klinge`).

---

## 3. Production Deployment Checklist

### Server Requirements
- PHP `^8.2` with extensions: `mbstring`, `intl`, `json`, `pdo`, `curl` (HTTP client), `simplexml` (XML formatter), `openssl` / `sodium`, and `redis` / `memcached` when using those drivers.
- `storage/` (including `logs/`, `framework/cache/`, `framework/session/`, `framework/temp/`) writable by the web server user.
- DocumentRoot **MUST** point to `public/` (never the project root!).
- Watch **case-sensitive filesystems** on Linux vs Windows/macOS when referencing views, namespaces, and config files (`app/Config/view.php`, not `View.php`).

### `base_url` Trailing Slash
In `.env` or `app/Config/app.php`, ensure `app.baseURL` ends with a trailing slash:
```env
app.baseURL = 'https://example.com/'
```

### Web Server Rewrites
- **Nginx**:
  ```nginx
  root /var/www/app/public;
  index index.php;
  location / {
      try_files $uri $uri/ /index.php$is_args$args;
  }
  location ~ /\.(?!well-known) { deny all; }
  ```
- **Apache**: enable `mod_rewrite` + `AllowOverride All` with `public/.htaccess`.
- **Never run `php klinge serve` in production** (development-only built-in PHP server on `localhost:3300`).

### Optimization & Cache Invalidation Gotcha
```bash
composer install --optimize-autoloader --no-dev
php klinge optimize
```
**GOTCHA**: When config caching or `FileLocator` caching (`app/Config/optimize.php`) is active, edits to `app/Config/*.php`, `.env`, or new class paths will **not** take effect until you clear caches (`php klinge cache:clear` / re-run `php klinge optimize`).
