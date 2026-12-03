---
name: blitzphp-utilities
description: Classes utilitaires BlitzPHP (Arr, Collection, LazyCollection, Date, Holiday, Text, Stringable, Uuid, Inflector, Helpers, Jwt), Formatter (JSON/XML/CSV/Array), Timer, helpers globaux (common.php + assets/date/filesystem/inflector/number/path/scl/url) et constantes du framework. S'active sur "Arr", "Collection", "Date", "Text", "Uuid", "Inflector", "Formatter", "timer()", "helper()" ou "constantes".
version: 2.0.0
---

# Classes Utilitaires, Formateurs, Helpers & Constantes BlitzPHP

`blitz-php/utilities` (`BlitzPHP\Utilities\*`) combiné à `BlitzPHP\Formatter`, `BlitzPHP\Debug\Timer` et `framework/src/Helpers/*` offre une bibliothèque standard complète — alliant le confort de `Arr`/`Collection`/`Str`/`Carbon` (façon Laravel) aux modules procéduraux `helper()` (façon CodeIgniter).

> **Skills associés** : `blitzphp-core` pour les globales de base (`service`, `config`, `view`), `blitzphp-api` pour `Resource` & les réponses JSON/XML/CSV.

## Documents de référence

| Référence | Quand la lire |
|---|---|
| `references/utilities-classes.md` | `Arr`, `Collection`, `LazyCollection`, `Date`/`Holiday`, `Text`/`Stringable`, `Uuid`, `Inflector`, `Helpers`, `Jwt`, `Formatter`, `Timer` |
| `references/helpers-and-constants.md` | Chargement & surcharge via `helper()`, `common.php`, `kint.php`, les 8 modules de helpers & constantes (`SECOND`..`DECADE`, `EXIT_*`, chemins) |

---

## Règles essentielles (avec justification)

1. **Utilisez `BlitzPHP\Utilities\*` au lieu d'importer `Illuminate\Support\*`** — BlitzPHP embarque `Arr`, `Collection`, `Date`, `Text`, `Uuid` et `Inflector` nativement sans dépendance Laravel.
2. **Chargez les modules de helpers optionnels avec `helper('nom')` ou dans `app/Config/autoload.php` `'helpers'`** — seuls `common.php` et `kint.php` sont chargés automatiquement au démarrage (`url` est aussi chargé par `BaseServices::autoloader()`).
3. **Les fonctions dans `app/Helpers/mon_helper.php` doivent être globales (sans `namespace`)** — `app/Helpers/` surcharge `{namespace}/Helpers/` et `SYST_PATH/Helpers/`.
4. **Utilisez `Date::setTestNow()` et `Text::freezeUuids()` / `createRandomStringsUsing()` dans vos specs Kahlan** pour des tests déterministes.

---

## Aide-mémoire rapide

```php
use BlitzPHP\Formatter\Formatter;
use BlitzPHP\Utilities\DateTime\Date;
use BlitzPHP\Utilities\Iterable\Arr;
use BlitzPHP\Utilities\Iterable\Collection;
use BlitzPHP\Utilities\String\Inflector;
use BlitzPHP\Utilities\String\Text;
use BlitzPHP\Utilities\String\Uuid;

// Collections & Tableaux
$emails = Collection::make($users)->where('active', true)->pluck('email')->unique()->values()->all();
$city   = Arr::get($payload, 'customer.address.city', 'Douala');

// Chaînes fluides & UUIDs
$slug   = Text::of('Café & Paiement #1')->slug()->toString(); // 'cafe-paiement-1'
$uuid   = Uuid::v7();
$plural = Inflector::pluralize('facture'); // supporte 'en' et 'fr'

// Dates & Jours fériés (FR, CM, US intégrés)
$due = Date::now()->addBusinessDays(5)->toDateString();

// Formateurs & Timer
$csv     = Formatter::type('csv')->format($rows);
$elapsed = timer()->record('sync', static fn () => $service->run());
```

---

## ❌ Anti-patterns

- ❌ Importer `Illuminate\Support\Arr`, `Illuminate\Support\Str` ou `Carbon\Carbon` alors que `BlitzPHP\Utilities\*` existe nativement.
- ❌ Utiliser `BlitzPHP\Utilities\Date` (alias déprécié — utilisez `BlitzPHP\Utilities\DateTime\Date`).
- ❌ Utiliser `Arr::dataGet()` (déprécié — utilisez `BlitzPHP\Utilities\Helpers::dataGet()` ou `Arr::get()`).
- ❌ Utiliser la constante `TEMP_PATH` (dépréciée — utilisez `FRAMEWORK_TEMP_PATH`).
