# Amorçage Kahlan, Matchers, PHPStan & Coding Standard

## Amorcer une application BlitzPHP dans `kahlan-config.php`

```php
<?php

declare(strict_types=1);

use BlitzPHP\Initializer\Boot;

$commandLine = $this->commandLine();
$commandLine->option('spec', 'default', 'spec');
$commandLine->option('ff', 'default', 1);

if (! defined('WEBROOT')) {
    define('WEBROOT', __DIR__ . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR);
}

$pathsConfigFile = realpath(__DIR__ . '/app/Config/paths.php');
$paths           = require $pathsConfigFile;

Boot::console($paths, $pathsConfigFile);
```

## Expectations & Doubles Kahlan courants

```php
expect($value)->toBe('exact');
expect($array)->toEqual(['a' => 1]);
expect($text)->toContain('sous-chaine');
expect($list)->toHaveLength(3);
expect($count)->toBeGreaterThan(0);
expect($fn)->toThrow(new RuntimeException('boom'));

// Mock / Stub avec Kahlan Double
use Kahlan\Plugin\Double;

$gateway = Double::instance(['implements' => [GatewayInterface::class]]);
allow($gateway)->toReceive('charge')->andReturn(true);
expect($gateway)->toReceive('charge')->once();
```

## Coding Standard (`.php-cs-fixer.dist.php`)

```php
use BlitzPHP\CodingStandard\Blitz;
use Nexus\CsConfig\Factory;
use PhpCsFixer\Finder;

$finder = Finder::create()
    ->files()
    ->in([__DIR__ . '/src']) // Exclure spec/ pour que static_lambda ne casse pas Kahlan !
    ->exclude('build')
    ->append([__FILE__]);

$overrides = [
    'declare_strict_types' => true,
    'void_return'          => true,
];

return Factory::create(new Blitz(), $overrides, [
    'cacheFile' => 'build/.php-cs-fixer.cache',
    'finder'    => $finder,
])->forLibrary('Mon App BlitzPHP', 'Auteur', 'email@example.com', 2026);
```

## PHPStan (`phpstan.neon.dist`)
```neon
parameters:
    level: 4
    phpVersion: 80200
    paths:
        - src
    treatPhpDocTypesAsCertain: false
```

## Scripts CI (`composer.json`)
```json
"scripts": {
    "analyze": "phpstan analyse",
    "cs": "php-cs-fixer fix --ansi --verbose --dry-run --diff",
    "cs:fix": "php-cs-fixer fix --ansi --verbose --diff",
    "test": "kahlan",
    "ci": ["@cs", "@analyze", "@test"]
}
```
