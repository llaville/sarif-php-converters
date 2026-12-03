<!-- markdownlint-disable MD013 MD033 -->
# Documentation

Here are the links to the documentation for versions that are still supported : 

- [SARIF PHP Converters 1.0](https://llaville.github.io/sarif-php-converters/1.0/)
- [SARIF PHP Converters 1.1](https://llaville.github.io/sarif-php-converters/1.1/)
- [SARIF PHP Converters 1.2](https://llaville.github.io/sarif-php-converters/1.2/)
- [SARIF PHP Converters 1.3](https://llaville.github.io/sarif-php-converters/1.3/)
- [SARIF PHP Converters 1.4](https://llaville.github.io/sarif-php-converters/1.4/)
- [SARIF PHP Converters 1.5](https://llaville.github.io/sarif-php-converters/1.5/)
- [SARIF PHP Converters 1.6](https://llaville.github.io/sarif-php-converters/1.6/)
- [SARIF PHP Converters 1.7](https://llaville.github.io/sarif-php-converters/1.7/)
- [SARIF PHP Converters 1.8](https://llaville.github.io/sarif-php-converters/1.8/)
- [SARIF PHP Converters 1.9](https://llaville.github.io/sarif-php-converters/1.9/)

Full documentation may be found in `docs` folder into this repository, and may be read online without to do anything else.

As alternative, you may generate a professional static site with [Material for MkDocs][mkdocs-material].

Configuration file `mkdocs.yml` is available and if you have Docker support, 
the documentation site can be simply build with following command:

```shell
docker run --rm -it -u "$(id -u):$(id -g)" -v ${PWD}:/docs squidfunk/mkdocs-material build --verbose
```

[mkdocs-material]: https://github.com/squidfunk/mkdocs-material
