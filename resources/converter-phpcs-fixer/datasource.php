<?php

declare(strict_types=1);

/**
 * This file is part of the Sarif-PHP-Converters package.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

use Bartlett\Sarif\Converter\Normalizer\PhpCsFixerNormalizer;
use Bartlett\Sarif\Converter\PhpCsFixerConverter;
use Bartlett\Sarif\Converter\Source\PhpCsFixerSource;

/**
 * @author Laurent Laville
 * @since Release 1.0.0
 */
return function (): Generator {
    $classes = [
        PhpCsFixerConverter::class,
        PhpCsFixerSource::class,
        PhpCsFixerNormalizer::class,
    ];
    foreach ($classes as $class) {
        yield $class;
    }
};
