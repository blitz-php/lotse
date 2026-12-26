# Référence Helpers Globaux & Constantes

## 1. Chargement & Surcharge des Helpers

- Chargés automatiquement au démarrage : `common.php`, `services.php` et `kint.php` (`dd()`, `dump()`, `d()`, `trace()`).
- Chargement à la demande : `helper('number')` ou `helper(['date', 'filesystem'])`, ou via `app/Config/autoload.php` `'helpers' => [...]`.
- Helpers namespacés : `helper('Acme\Blog\blog')` (les fonctions déclarées restent globales).
- **Ordre de résolution** (tous les fichiers correspondants sont chargés pour permettre la surcharge) : `app/Helpers/` -> `{namespace}/Helpers/` -> `SYST_PATH/Helpers/`.

## 2. Globales toujours disponibles (`common.php` & `services.php`)

- **Cœur** : `env()`, `helper()`, `service()`, `single_service()`, `command()`, `config()`, `container()`, `controller()`, `model()`, `event()`, `logger()`, `cache()`, `cookie()`, `request()`, `response()`, `session()`, `show404()`.
- **Redirections & Sécurité** : `redirection()`, `redirect()`, `back()`, `link_to()`, `force_https()`, `esc()`, `h()`, `purify()`, `csrf_token()`, `csrf_field()`, `csrf_meta()`, `method_field()`.
- **Environnement & Requête** : `environment()`, `on_dev()`, `on_prod()`, `on_test()`, `is_cli()`, `is_php()`, `is_windows()`, `is_https()`, `is_online()`, `is_ajax_request()`, `ip_address()`.
- **Vues, i18n & Divers** : `view()`, `view_exist()`, `component()`, `__()`, `lang()`, `old()`, `timer()`, `collect()`, `value()`, `with()`, `tap()`, `last()`, `invade()`.

## 3. Modules de Helpers chargeables (`framework/src/Helpers/`)

| Module | Fonctions principales |
|---|---|
| `assets` | `css_url()`, `js_url()`, `lib_css_url()`, `lib_js_url()`, `styles()`, `scripts()`, `img_url()`, `img()`, `mix()` |
| `date` | `now()`, `timezone_select()` |
| `filesystem` | `directory_map()`, `directory_mirror()`, `write_file()`, `delete_files()`, `get_filenames()`, `get_file_info()`, `octal_permissions()` |
| `inflector` | `plural()`, `singular()`, `camelize()`, `pascalize()`, `underscore()`, `dasherize()`, `humanize()`, `tableize()`, `classify()`, `ordinalize()` |
| `number` | `number_to_size()`, `number_to_amount()`, `number_to_currency()`, `format_number()`, `number_to_roman()` |
| `path` | `root_path()`, `base_path()`, `app_path()`, `config_path()`, `storage_path()`, `public_path()`, `view_path()`, `layout_path()`, `partial_path()`, `*_exist()`, `include_*()` |
| `scl` | `scl_upLoad()`, `scl_minimizeImg()`, `scl_generateKeys()`, `scl_date()`, `scl_translate_date()`, `scl_truncate()`, `scl_byte2size()`, `scl_int2letter()` |
| `url` | `url()`, `site_url()`, `base_url()`, `current_url()`, `previous_url()`, `uri_string()`, `route()`, `action()`, `url_to()`, `url_is()`, `anchor()`, `mailto()`, `link_active()` |

## 4. Constantes du Framework (`constants.php` & `Boot.php`)

- **Chemins** : `ROOTPATH`, `APP_PATH`, `STORAGE_PATH`, `BOOT_PATH`, `TEST_PATH`, `PUBLIC_PATH`, `WEBROOT`, `CONFIG_PATH`, `CONTROLLER_PATH`, `HELPER_PATH`, `MIDDLEWARE_PATH`, `RESOURCE_PATH`, `VIEW_PATH`, `LAYOUT_PATH`, `FRAMEWORK_STORAGE_PATH`, `APP_STORAGE_PATH`, `FRAMEWORK_TEMP_PATH`, `VIEW_CACHE_PATH`, `LOG_PATH`, `SYST_PATH`, `VENDOR_PATH`, `COMPOSER_PATH`, `BASEPATH`.
- **Temps (secondes)** : `SECOND` (`1`), `MINUTE` (`60`), `HOUR` (`3600`), `DAY` (`86400`), `WEEK` (`604800`), `MONTH` (`2592000`), `QUARTER` (`7776000`), `YEAR` (`31536000`), `DECADE` (`315360000`).
- **Codes de sortie CLI** : `EXIT_SUCCESS` (`0`), `EXIT_ERROR` (`1`), `EXIT_CONFIG` (`3`), `EXIT_UNKNOWN_FILE` (`4`), `EXIT_UNKNOWN_CLASS` (`5`), `EXIT_UNKNOWN_METHOD` (`6`), `EXIT_USER_INPUT` (`7`), `EXIT_DATABASE` (`8`).
- **Cœur** : `APP_NAMESPACE`, `DS`, `ENVIRONMENT`, `BLITZ_CORE_VERSION`, `BLITZ_DEBUG`.
