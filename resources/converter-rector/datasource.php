<?php

declare(strict_types=1);

/**
 * This file is part of the Sarif-PHP-Converters package.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

use Bartlett\Sarif\Converter\Normalizer\RectorNormalizer;
use Bartlett\Sarif\Converter\RectorConverter;
use Bartlett\Sarif\Converter\Source\RectorSource;

/**
 * @author Laurent Laville
 * @since Release 1.0.0
 */
return function (): Generator {
    $classes = [
        RectorConverter::class,
        RectorSource::class,
        RectorNormalizer::class,
    ];
    foreach ($classes as $class) {
        yield $class;
    }
};
