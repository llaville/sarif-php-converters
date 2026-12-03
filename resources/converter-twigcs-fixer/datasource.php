<?php

declare(strict_types=1);

/**
 * This file is part of the Sarif-PHP-Converters package.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

use Bartlett\Sarif\Converter\Normalizer\TwigCsFixerNormalizer;
use Bartlett\Sarif\Converter\Source\TwigCsFixerSource;
use Bartlett\Sarif\Converter\TwigCsFixerConverter;

/**
 * @author Laurent Laville
 * @since Release 1.0.0
 */
return function (): Generator {
    $classes = [
        TwigCsFixerConverter::class,
        TwigCsFixerSource::class,
        TwigCsFixerNormalizer::class,
    ];
    foreach ($classes as $class) {
        yield $class;
    }
};
