# Global Helpers & Constants Reference

## 1. Loading & Overriding Helpers

- Always auto-loaded at boot: `common.php`, `services.php`, and `kint.php` (`dd()`, `dump()`, `d()`, `trace()`).
- Load on demand: `helper('number')` or `helper(['date', 'filesystem'])`, or list in `app/Config/autoload.php` `'helpers' => [...]`.
- Namespaced helpers: `helper('Acme\Blog\blog')` (functions inside are still global).
- **Load order** (all matching files load so app overrides system): `app/Helpers/` -> `{namespace}/Helpers/` -> `SYST_PATH/Helpers/`.

## 2. Always-Available Globals (`common.php` & `services.php`)

- **Core**: `env()`, `helper()`, `service()`, `single_service()`, `command()`, `config()`, `container()`, `controller()`, `model()`, `event()`, `logger()`, `cache()`, `cookie()`, `request()`, `response()`, `session()`, `show404()`.
- **Redirects & Security**: `redirection()`, `redirect()`, `back()`, `link_to()`, `force_https()`, `esc()`, `h()`, `purify()`, `csrf_token()`, `csrf_field()`, `csrf_meta()`, `method_field()`.
- **Environment & Request**: `environment()`, `on_dev()`, `on_prod()`, `on_test()`, `is_cli()`, `is_php()`, `is_windows()`, `is_https()`, `is_online()`, `is_ajax_request()`, `ip_address()`.
- **Views, i18n & Misc**: `view()`, `view_exist()`, `component()`, `__()`, `lang()`, `old()`, `timer()`, `collect()`, `value()`, `with()`, `tap()`, `last()`, `invade()`.

## 3. Loadable Helper Modules (`framework/src/Helpers/`)

| Module | Key functions |
|---|---|
| `assets` | `css_url()`, `js_url()`, `lib_css_url()`, `lib_js_url()`, `styles()`, `scripts()`, `img_url()`, `img()`, `mix()` |
| `date` | `now()`, `timezone_select()` |
| `filesystem` | `directory_map()`, `directory_mirror()`, `write_file()`, `delete_files()`, `get_filenames()`, `get_file_info()`, `octal_permissions()` |
| `inflector` | `plural()`, `singular()`, `camelize()`, `pascalize()`, `underscore()`, `dasherize()`, `humanize()`, `tableize()`, `classify()`, `ordinalize()` |
| `number` | `number_to_size()`, `number_to_amount()`, `number_to_currency()`, `format_number()`, `number_to_roman()` |
| `path` | `root_path()`, `base_path()`, `app_path()`, `config_path()`, `storage_path()`, `public_path()`, `view_path()`, `layout_path()`, `partial_path()`, `*_exist()`, `include_*()` |
| `scl` | `scl_upLoad()`, `scl_minimizeImg()`, `scl_generateKeys()`, `scl_date()`, `scl_translate_date()`, `scl_truncate()`, `scl_byte2size()`, `scl_int2letter()` |
| `url` | `url()`, `site_url()`, `base_url()`, `current_url()`, `previous_url()`, `uri_string()`, `route()`, `action()`, `url_to()`, `url_is()`, `anchor()`, `mailto()`, `link_active()` |

## 4. Framework Constants (`constants.php` & `Boot.php`)

- **Paths**: `ROOTPATH`, `APP_PATH`, `STORAGE_PATH`, `BOOT_PATH`, `TEST_PATH`, `PUBLIC_PATH`, `WEBROOT`, `CONFIG_PATH`, `CONTROLLER_PATH`, `HELPER_PATH`, `MIDDLEWARE_PATH`, `RESOURCE_PATH`, `VIEW_PATH`, `LAYOUT_PATH`, `FRAMEWORK_STORAGE_PATH`, `APP_STORAGE_PATH`, `FRAMEWORK_TEMP_PATH`, `VIEW_CACHE_PATH`, `LOG_PATH`, `SYST_PATH`, `VENDOR_PATH`, `COMPOSER_PATH`, `BASEPATH`.
- **Time (seconds)**: `SECOND` (`1`), `MINUTE` (`60`), `HOUR` (`3600`), `DAY` (`86400`), `WEEK` (`604800`), `MONTH` (`2592000`), `QUARTER` (`7776000`), `YEAR` (`31536000`), `DECADE` (`315360000`).
- **Exit codes**: `EXIT_SUCCESS` (`0`), `EXIT_ERROR` (`1`), `EXIT_CONFIG` (`3`), `EXIT_UNKNOWN_FILE` (`4`), `EXIT_UNKNOWN_CLASS` (`5`), `EXIT_UNKNOWN_METHOD` (`6`), `EXIT_USER_INPUT` (`7`), `EXIT_DATABASE` (`8`).
- **Core**: `APP_NAMESPACE`, `DS`, `ENVIRONMENT`, `BLITZ_CORE_VERSION`, `BLITZ_DEBUG`.
