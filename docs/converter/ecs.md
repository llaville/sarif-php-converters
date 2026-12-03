<!-- markdownlint-disable MD013 -->
# Easy-Coding-Standard Converter

[![easy-coding-standard/easy-coding-standard - GitHub](https://github-stats-extended.vercel.app/api/pin/?username=ecsphp&repo=ecs&show_owner=true)](https://github.com/ecsphp/ecs)

> [!NOTE]
>
> Available since version 1.0.0

## Table Of Contents

1. [Requirements](#requirements)
2. [Installation](#installation)
3. [Usage](#usage)
4. [Learn more](#learn-more)
5. [IDE Integration](#ide-integration)
6. [Web SARIF viewer](#web-sarif-viewer)

![ecs converter](../assets/images/converter-ecs.graphviz.svg)

## Requirements

* [Easy-Coding-Standard][ecs] requires PHP version 7.2.0 or greater,
* This SARIF converter requires at least Easy-Coding-Standard version 12.3.1

> [!CAUTION]
> Since release 1.7.0 of `bartlett/sarif-php-converters`, to avoid BC breaks,
> ECS versions supported is limited to 13.2.19

<!-- admonition separator -->

> [!WARNING]
> We do not support anymore ECS. The converter is now outdated, but still functional.

## Installation

```shell
composer require --dev symplify/easy-coding-standard bartlett/sarif-php-converters
```

## Usage

> [!WARNING]
>
> As Easy-Coding-Standard is not able to load custom output format on fly without to modify the `LazyContainerFactory`
> (see e.g: [add junit output formatter](https://github.com/easy-coding-standard/easy-coding-standard/pull/212)),
> we have no other alternative that using the **Console Tool** convert command.

### :material-numeric-1-box: Create a basic ECS config file

For example :

```php
<?php

declare(strict_types=1);

use PhpCsFixer\Fixer\Import\NoUnusedImportsFixer;
use Symplify\EasyCodingStandard\Config\ECSConfig;

return ECSConfig::configure()
    ->withPaths([
        __DIR__ . '/examples',
        __DIR__ . '/src',
        __DIR__ . '/tests',
    ])

    // Report absolute path on filenames
    ->withRealPathReporting(true)

    // add a single rule
    ->withRules([
        NoUnusedImportsFixer::class,
    ])

    // add sets - group of rules
    ->withPreparedSets(
         arrays: true,
         namespaces: true,
         spaces: true,
         docblocks: true,
         comments: true,
    )
;
```

### :material-numeric-2-box: Build the native checkstyle output report

```shell
vendor/bin/ecs check --output-format=checkstyle > examples/ecs/checkstyle.xml
```

> [!WARNING]
>
> Be sure to specify absolute path to source code to analyze, otherwise the Console Tool `convert` command
> will raise some warnings about file names.
>
> Add into your `ecs.php` config file, at least the following directive (available only since version 12.3.1) :
>
> ```php
> <?php
> return ECSConfig::configure()->withRealPathReporting(true);
> ```

### :material-numeric-3-box: And finally, convert it to SARIF with the **Console Tool**

```shell
php report-converter convert ecs --input-format=checkstyle --input-file=examples/ecs/checkstyle.xml -v
```

> [!TIP]
>
> * Without verbose option (`-v`) the Console Tool will print a compact SARIF version.
> * `--output-file` option allows to write a copy of the report to a file. By default, the Console Tool will always print the specified report to the standard output.

## Learn more

* See demo [`examples/ecs/`][example-folder] directory into this repository.

## IDE Integration

The SARIF report file `[*].sarif.json` is automagically recognized and interpreted by PhpStorm (2024).

![PHPStorm integration](../assets/images/phpstorm-ecs.png)

## Web SARIF viewer

With the [React based component][sarif-web-component], you are able to explore a sarif report file previously generated.

For example:

![sarif-web-ecs](../assets/images/sarif-web-ecs.png)

[example-folder]: https://github.com/llaville/sarif-php-converters/blob/1.0/examples/ecs/
[ecs]: https://github.com/ecsphp/ecs
[sarif-web-component]: https://github.com/Microsoft/sarif-web-component
