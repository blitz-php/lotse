---
name: blitzphp-utilities
description: BlitzPHP utility classes (Arr, Collection, LazyCollection, Date, Holiday, Text, Stringable, Uuid, Inflector, Helpers, Jwt), Formatter (JSON/XML/CSV/Array), Timer, global helpers (common.php + assets/date/filesystem/inflector/number/path/scl/url), and framework constants. Activates on mentions of "Arr", "Collection", "Date", "Text", "Uuid", "Inflector", "Formatter", "timer()", "helper()", or "constants".
version: 2.0.0
---

# BlitzPHP Utilities, Formatters, Helpers & Constants

`blitz-php/utilities` (`BlitzPHP\Utilities\*`) combined with `BlitzPHP\Formatter`, `BlitzPHP\Debug\Timer`, and `framework/src/Helpers/*` provides BlitzPHP's rich standard library — styled like Laravel's `Arr`/`Collection`/`Str`/`Carbon` alongside CodeIgniter's procedural `helper()` modules.

> **Related skills**: `blitzphp-core` for core globals (`service`, `config`, `view`), `blitzphp-api` for `Resource` & JSON/XML/CSV responses.

## Reference Documents

| Reference | When to read |
|---|---|
| `references/utilities-classes.md` | `Arr`, `Collection`, `LazyCollection`, `Date`/`Holiday`, `Text`/`Stringable`, `Uuid`, `Inflector`, `Helpers`, `Jwt`, `Formatter`, `Timer` |
| `references/helpers-and-constants.md` | `helper()` loading/override rules, `common.php`, `kint.php`, all 8 loadable helper modules & constants (`SECOND`..`DECADE`, `EXIT_*`, paths) |

---

## Core Rules (With Reasons)

1. **Use `BlitzPHP\Utilities\*` instead of `Illuminate\Support\*`** — BlitzPHP ships `Arr`, `Collection`, `Date`, `Text`, `Uuid`, `Inflector` natively with zero Laravel dependency.
2. **Load optional helper files with `helper('name')` or `app/Config/autoload.php` `'helpers'`** — only `common.php` and `kint.php` load automatically at boot; `assets`, `date`, `filesystem`, `inflector`, `number`, `path`, `scl`, and `url` load on demand (note: `url` is also loaded by `BaseServices::autoloader()`).
3. **Never write `app/Helpers/my_helper.php` functions expecting a namespace** — BlitzPHP helper files define **global** procedural functions, and `app/Helpers/` overrides `{namespace}/Helpers/` and `SYST_PATH/Helpers/`.
4. **Use `Date::setTestNow()` and `Text::freezeUuids()` / `createRandomStringsUsing()` in Kahlan specs** — keeps time- and UUID-dependent tests deterministic.

---

## Quick Reference

```php
use BlitzPHP\Formatter\Formatter;
use BlitzPHP\Utilities\DateTime\Date;
use BlitzPHP\Utilities\Iterable\Arr;
use BlitzPHP\Utilities\Iterable\Collection;
use BlitzPHP\Utilities\String\Inflector;
use BlitzPHP\Utilities\String\Text;
use BlitzPHP\Utilities\String\Uuid;

// Collections & Arrays
$emails = Collection::make($users)->where('active', true)->pluck('email')->unique()->values()->all();
$city   = Arr::get($payload, 'customer.address.city', 'Douala');

// Fluent Strings & UUIDs
$slug   = Text::of('Café & Paiement #1')->slug()->toString(); // 'cafe-paiement-1'
$uuid   = Uuid::v7();
$plural = Inflector::pluralize('facture'); // supports 'en' and 'fr'

// Dates & Holidays (FR, CM, US built-in)
$due = Date::now()->addBusinessDays(5)->toDateString();

// Formatters & Timer
$csv = Formatter::type('csv')->format($rows);
$elapsed = timer()->record('sync', static fn () => $service->run());
```

---

## ❌ Anti-Patterns

- ❌ Importing `Illuminate\Support\Arr`, `Illuminate\Support\Str`, or `Carbon\Carbon` when `BlitzPHP\Utilities\*` already covers it.
- ❌ Using `BlitzPHP\Utilities\Date` (deprecated alias — use `BlitzPHP\Utilities\DateTime\Date`).
- ❌ Using `Arr::dataGet()` (deprecated — use `BlitzPHP\Utilities\Helpers::dataGet()` or `Arr::get()`).
- ❌ Using `TEMP_PATH` constant (deprecated — use `FRAMEWORK_TEMP_PATH`).
