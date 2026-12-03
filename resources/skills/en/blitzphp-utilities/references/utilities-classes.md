# BlitzPHP Utilities, Formatter & Timer Reference

## 1. Arrays & Collections (`BlitzPHP\Utilities\Iterable\*`)

- **`Arr`** (`Macroable`):
  - Dot notation & typed access: `get`, `set`, `add`, `push`, `pull`, `forget`, `has`, `hasAll`, `hasAny`, `exists`, `only`, `except`, `select`, `string`, `integer`, `float`, `boolean`, `array`, `dot`, `undot`.
  - CakePHP Hash paths: `extract`, `check`, `insert`, `remove`, `expand`, `combine`, `sortField`, `flattenSeparator`.
  - Functional: `map`, `mapWithKeys`, `filter`, `reject`, `where`, `whereNotNull`, `pluck`, `keyBy`, `partition`, `collapse`, `flatten`, `first`, `last`, `sole`, `random`, `shuffle`, `sort`, `sortRecursive`, `wrap`, `toCssClasses`, `toCssStyles`.
- **`Collection` & `LazyCollection`** (`Enumerable`, `Macroable`):
  - Creation: `make`, `wrap`, `unwrap`, `empty`, `range`, `times`, `collect()`, `lazy()`.
  - Pipelines: `where`, `whereStrict`, `whereNull`, `whereNotNull`, `whereIn`, `whereBetween`, `whereInstanceOf`, `firstWhere`, `firstOrFail`, `sole`, `map`, `flatMap`, `mapWithKeys`, `mapInto`, `groupBy`, `keyBy`, `countBy`, `chunk`, `split`, `sliding`, `forPage`, `unique`, `duplicates`, `diff`, `intersect`, `zip`, `pipe`, `tap`, `each`, `reduce`, `average`/`avg`, `median`, `mode`, `sum`, `min`, `max`, `toArray`, `toJson`.
  - `LazyCollection` adds generator-backed `eager()`, `remember()`, `takeUntilTimeout()`, `throttle()`, `tapEach()`.

## 2. Dates & Holidays (`BlitzPHP\Utilities\DateTime\Date` & `Holiday`)

- Factories: `now()`, `today()`, `tomorrow()`, `yesterday()`, `parse()`, `parseLocalized()`, `createFromFormat()`, `createFromAnyFormat()`, `createFromTimestamp()`, `period()`.
- Formatting: `toDateTimeString()`, `toDateString()`, `toTimeString()`, `toLocalizedString()`, `isoFormat()`, `diffForHumans()`, `diffForHumansLocale()`, `toRangeString()`.
- Business days & immutable math: `addDays()`, `subMonths()`, `addBusinessDays()`, `subBusinessDays()`, `diffInBusinessDays()`, `startOfDay()`, `endOfMonth()`, `isHoliday()` (`FR`, `CM`, `US` defaults in `Holiday`), `isWeekend()`, `isWeekday()`, `isPast()`, `isFuture()`, `setTestNow()`.

## 3. Strings, UUIDs & Inflector (`BlitzPHP\Utilities\String\*`)

- **`Text` & `Stringable`** (`Text::of($str)`):
  - Cases: `camel`, `studly`, `pascal`, `snake`, `kebab`, `lower`, `upper`, `title`, `headline`, `apa`, `slug`, `ascii`, `transliterate`, `to*Case()`.
  - Search/edit: `contains`, `startsWith`, `endsWith`, `is`, `isUuid`, `isUlid`, `isJson`, `isUrl`, `after`, `afterLast`, `before`, `beforeLast`, `between`, `chopStart`, `chopEnd`, `limit`, `words`, `mask`, `squish`, `replaceMatches`, `markdown`, `inlineMarkdown`.
  - Generators & test fakes: `password()`, `random()`, `uuid()`, `uuid7()`, `ulid()`, `freezeUuids()`, `createRandomStringsUsing()`.
- **`Uuid`**: `v1()`–`v8()`, `nil()`, `max()`, `sequential()`, `isValid()`, `getVersion()`, `toBinary()`, `toInteger()`.
- **`Inflector`**: `setLanguage('en'|'fr')`, `pluralize()`, `singularize()`, `camelize()`, `pascalize()`, `underscore()`, `dasherize()`, `humanize()`, `tableize()`, `classify()`, `variable()`.

## 4. `Helpers`, `Jwt`, `Formatter` & `Timer`

- **`BlitzPHP\Utilities\Helpers`**: `dataGet`, `dataSet`, `dataFill`, `dataForget`, `dataHas`, `invade` (`Invader`/`StaticInvader`), `retry`, `throwIf`, `tap`, `with`, `when`, `value`, `esc`, `purify`, `isCli`, `isPhp`, `isAjaxRequest`, `ipAddress`.
- **`BlitzPHP\Utilities\Jwt`**: `instance()`, `encode()`, `decode()`, `payload()`, `getToken()`, `getAuthorization()`.
- **`BlitzPHP\Formatter\Formatter`**: `Formatter::type('json'|'xml'|'csv'|'array')->format($data)` and `->parse($raw)` (`CsvFormatter` outputs UTF-16LE for Excel; `XmlFormatter` requires `ext-simplexml`).
- **`BlitzPHP\Debug\Timer`**: `timer()->start('job')`, `stop('job')`, `getElapsedTime('job')`, `record('job', fn () => ...)`.
