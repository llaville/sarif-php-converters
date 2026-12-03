<?php

declare(strict_types=1);

/**
 * This file is part of the Sarif-PHP-Converters package.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

use Bartlett\Sarif\Converter\Normalizer\StructArmedNormalizer;
use Bartlett\Sarif\Converter\Source\StructArmedSource;
use Bartlett\Sarif\Converter\StructArmedConverter;

/**
 * @author Laurent Laville
 * @since Release 1.19.0
 */
return function (): Generator {
    $classes = [
        StructArmedConverter::class,
        StructArmedSource::class,
        StructArmedNormalizer::class,
    ];
    foreach ($classes as $class) {
        yield $class;
    }
};
