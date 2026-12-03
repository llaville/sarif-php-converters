<?php

declare(strict_types=1);

/**
 * This file is part of the Sarif-PHP-Converters package.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

use Bartlett\Sarif\Converter\Normalizer\PhpCsNormalizer;
use Bartlett\Sarif\Converter\PhpCsConverter;
use Bartlett\Sarif\Converter\Source\PhpCsSource;

/**
 * @author Laurent Laville
 * @since Release 1.0.0
 */
return function (): Generator {
    $classes = [
        PhpCsConverter::class,
        PhpCsSource::class,
        PhpCsNormalizer::class,
    ];
    foreach ($classes as $class) {
        yield $class;
    }
};
