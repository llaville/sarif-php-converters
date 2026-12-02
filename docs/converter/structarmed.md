<!-- markdownlint-disable MD013 -->
# StructArmed Converter

[![boundwize/structarmed - GitHub](https://github-stats-extended.vercel.app/api/pin/?username=boundwize&repo=structarmed&show_owner=true)](https://github.com/boundwize/structarmed)

> [!NOTE]
>
> Available since version 1.19.0

## Table Of Contents

1. [Requirements](#requirements)
2. [Installation](#installation)
3. [Usage](#usage)
4. [Learn more](#learn-more)
5. [Web SARIF viewer](#web-sarif-viewer)

![structarmed converter](../assets/images/converter-structarmed.graphviz.svg)

## Requirements

* [StructArmed][structarmed] requires PHP version 8.2 or greater.

```json
{
    "require-dev": {
        "boundwize/structarmed": "^0.22"
    }
}
```

## Installation

```shell
composer require --dev boundwize/structarmed bartlett/sarif-php-converters
```

## Usage

> [!WARNING]
>
> As StructArmed is not able to specify/boot custom renderer,
> we have no other alternative that using the **Console Tool** convert command.

### :material-numeric-1-box: Build the JSON output report

```shell
vendor/bin/structarmed init --preset=psr4
vendor/bin/structarmed analyse /path/to/source/code --basepath /path/to/source/code --report=json --summary > examples/structarmed/native-analysis.json
# or
vendor/bin/structarmed analyse /path/to/source/code --basepath /path/to/source/code --config /path/to/structarmed.php --report=json --summary > examples/structarmed/native-analysis.json
```

### :material-numeric-2-box: And finally, convert it to SARIF with the **Console Tool**

```shell
php report-converter convert structarmed --input-format=json --input-file=examples/structarmed/native-analysis.json -v
```

> [!TIP]
>
> * Without verbose option (`-v`) the Console Tool will print a compact SARIF version.
> * `--output-file` option allows to write a copy of the report to a file. By default, the Console Tool will always print the specified report to the standard output.

## Learn more

* See demo [`examples/structarmed/`][example-folder] directory into this repository.

## Web SARIF viewer

With the [React based component][sarif-web-component], you are able to explore a sarif report file previously generated.

For example:

![sarif-web-structarmed](../assets/images/sarif-web-structarmed.png)

[example-folder]: https://github.com/llaville/sarif-php-converters/blob/1.19/examples/structarmed/
[structarmed]: https://github.com/boundwize/structarmed
[sarif-web-component]: https://github.com/Microsoft/sarif-web-component
