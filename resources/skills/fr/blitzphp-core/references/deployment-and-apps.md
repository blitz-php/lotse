# Multi-applications, Environnements & Déploiement

## 1. Environnements (`ENVIRONMENT`)

- Environnements intégrés :
  - `production` (défaut si `ENVIRONMENT` absent ; masque les traces d'erreur détaillées)
  - `development` (affiche les pages d'erreur détaillées Whoops)
  - `testing` (**strictement réservé aux tests automatisés** — ne jamais l'utiliser pour du dev local !)
- Configuration via `.env` (`ENVIRONMENT = development`), `php klinge env production`, Apache `SetEnv ENVIRONMENT production` ou Nginx `fastcgi_param ENVIRONMENT "production";`.
- Helpers : `environment()`, `on_dev()`, `on_prod()`, `on_test()`.

---

## 2. Gérer plusieurs applications / Déplacer `app/`

Plusieurs applications BlitzPHP peuvent partager un même `vendor/` (ou déplacer `app/`) :
1. Retirez `"App\\": "app"` de `autoload.psr-4` dans `composer.json` et lancez `composer dump-autoload`.
2. Mettez à jour `'app'` et `'composer'` dans `app/Config/paths.php`.
3. Mettez à jour `$paths_config_file` dans `public/index.php` (et `klinge`).

---

## 3. Checklist de déploiement en production

### Prérequis serveur
- PHP `^8.2` avec extensions : `mbstring`, `intl`, `json`, `pdo`, `curl` (Client HTTP), `simplexml` (XmlFormatter), `openssl` / `sodium`, et `redis` / `memcached` selon les pilotes choisis.
- `storage/` (`logs/`, `framework/cache/`, `framework/session/`, `framework/temp/`) accessible en écriture par le serveur web.
- Le `DocumentRoot` **DOIT** pointer sur `public/` (jamais à la racine du projet !).
- Attention à la **sensibilité à la casse** sous Linux (`app/Config/view.php`, et non `View.php`).

### Slash final sur `base_url`
Dans `.env` ou `app/Config/app.php`, terminez toujours `app.baseURL` par `/` :
```env
app.baseURL = 'https://example.com/'
```

### Réécriture Apache / Nginx
- **Nginx** :
  ```nginx
  root /var/www/app/public;
  index index.php;
  location / {
      try_files $uri $uri/ /index.php$is_args$args;
  }
  location ~ /\.(?!well-known) { deny all; }
  ```
- **Apache** : activez `mod_rewrite` + `AllowOverride All` avec `public/.htaccess`.
- **N'utilisez jamais `php klinge serve` en production** (serveur PHP de développement sur `localhost:3300`).

### Optimisation & Invalidation de cache
```bash
composer install --optimize-autoloader --no-dev
php klinge optimize
```
**PIÈGE** : Une fois le cache de configuration ou de `FileLocator` activé (`app/Config/optimize.php`), toute modification de `app/Config/*.php`, de `.env` ou de chemin de fichier reste **ignorée** tant que le cache n'est pas vidé (`php klinge cache:clear` / relance de `php klinge optimize`).
