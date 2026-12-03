# Référence Classes Utilitaires, Formatter & Timer

## 1. Tableaux & Collections (`BlitzPHP\Utilities\Iterable\*`)

- **`Arr`** (`Macroable`) :
  - Notation pointée & accès typé : `get`, `set`, `add`, `push`, `pull`, `forget`, `has`, `hasAll`, `hasAny`, `exists`, `only`, `except`, `select`, `string`, `integer`, `float`, `boolean`, `array`, `dot`, `undot`.
  - Chemins style CakePHP Hash : `extract`, `check`, `insert`, `remove`, `expand`, `combine`, `sortField`, `flattenSeparator`.
  - Fonctionnel : `map`, `mapWithKeys`, `filter`, `reject`, `where`, `whereNotNull`, `pluck`, `keyBy`, `partition`, `collapse`, `flatten`, `first`, `last`, `sole`, `random`, `shuffle`, `sort`, `sortRecursive`, `wrap`, `toCssClasses`, `toCssStyles`.
- **`Collection` & `LazyCollection`** (`Enumerable`, `Macroable`) :
  - Création : `make`, `wrap`, `unwrap`, `empty`, `range`, `times`, `collect()`, `lazy()`.
  - Pipelines : `where`, `whereStrict`, `whereNull`, `whereNotNull`, `whereIn`, `whereBetween`, `whereInstanceOf`, `firstWhere`, `firstOrFail`, `sole`, `map`, `flatMap`, `mapWithKeys`, `mapInto`, `groupBy`, `keyBy`, `countBy`, `chunk`, `split`, `sliding`, `forPage`, `unique`, `duplicates`, `diff`, `intersect`, `zip`, `pipe`, `tap`, `each`, `reduce`, `average`/`avg`, `median`, `mode`, `sum`, `min`, `max`, `toArray`, `toJson`.
  - `LazyCollection` ajoute les générateurs `eager()`, `remember()`, `takeUntilTimeout()`, `throttle()`, `tapEach()`.

## 2. Dates & Jours fériés (`BlitzPHP\Utilities\DateTime\Date` & `Holiday`)

- Fabriques : `now()`, `today()`, `tomorrow()`, `yesterday()`, `parse()`, `parseLocalized()`, `createFromFormat()`, `createFromAnyFormat()`, `createFromTimestamp()`, `period()`.
- Formatage : `toDateTimeString()`, `toDateString()`, `toTimeString()`, `toLocalizedString()`, `isoFormat()`, `diffForHumans()`, `diffForHumansLocale()`, `toRangeString()`.
- Jours ouvrés & arithmétique immuable : `addDays()`, `subMonths()`, `addBusinessDays()`, `subBusinessDays()`, `diffInBusinessDays()`, `startOfDay()`, `endOfMonth()`, `isHoliday()` (`FR`, `CM`, `US` intégrés dans `Holiday`), `isWeekend()`, `isWeekday()`, `isPast()`, `isFuture()`, `setTestNow()`.

## 3. Chaînes, UUIDs & Inflector (`BlitzPHP\Utilities\String\*`)

- **`Text` & `Stringable`** (`Text::of($str)`) :
  - Casse : `camel`, `studly`, `pascal`, `snake`, `kebab`, `lower`, `upper`, `title`, `headline`, `apa`, `slug`, `ascii`, `transliterate`, `to*Case()`.
  - Recherche/édition : `contains`, `startsWith`, `endsWith`, `is`, `isUuid`, `isUlid`, `isJson`, `isUrl`, `after`, `afterLast`, `before`, `beforeLast`, `between`, `chopStart`, `chopEnd`, `limit`, `words`, `mask`, `squish`, `replaceMatches`, `markdown`, `inlineMarkdown`.
  - Générateurs & mocks : `password()`, `random()`, `uuid()`, `uuid7()`, `ulid()`, `freezeUuids()`, `createRandomStringsUsing()`.
- **`Uuid`** : `v1()`–`v8()`, `nil()`, `max()`, `sequential()`, `isValid()`, `getVersion()`, `toBinary()`, `toInteger()`.
- **`Inflector`** : `setLanguage('en'|'fr')`, `pluralize()`, `singularize()`, `camelize()`, `pascalize()`, `underscore()`, `dasherize()`, `humanize()`, `tableize()`, `classify()`, `variable()`.

## 4. `Helpers`, `Jwt`, `Formatter` & `Timer`

- **`BlitzPHP\Utilities\Helpers`** : `dataGet`, `dataSet`, `dataFill`, `dataForget`, `dataHas`, `invade` (`Invader`/`StaticInvader`), `retry`, `throwIf`, `tap`, `with`, `when`, `value`, `esc`, `purify`, `isCli`, `isPhp`, `isAjaxRequest`, `ipAddress`.
- **`BlitzPHP\Utilities\Jwt`** : `instance()`, `encode()`, `decode()`, `payload()`, `getToken()`, `getAuthorization()`.
- **`BlitzPHP\Formatter\Formatter`** : `Formatter::type('json'|'xml'|'csv'|'array')->format($data)` et `->parse($raw)` (`CsvFormatter` génère du UTF-16LE pour Excel ; `XmlFormatter` requiert `ext-simplexml`).
- **`BlitzPHP\Debug\Timer`** : `timer()->start('job')`, `stop('job')`, `getElapsedTime('job')`, `record('job', fn () => ...)`.
