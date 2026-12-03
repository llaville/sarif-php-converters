<?php

declare(strict_types=1);

/**
 * This file is part of the Sarif-PHP-Converters package.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

use Bartlett\Sarif\Converter\Case\EcsHelpUriCaseConverter;
use Bartlett\Sarif\Converter\EcsConverter;
use Bartlett\Sarif\Converter\Normalizer\EcsNormalizer;
use Bartlett\Sarif\Converter\Source\EcsSource;

/**
 * @author Laurent Laville
 * @since Release 1.0.0
 */
return function (): Generator {
    $classes = [
        EcsConverter::class,
        EcsSource::class,
        EcsNormalizer::class,
        EcsHelpUriCaseConverter::class,
    ];
    foreach ($classes as $class) {
        yield $class;
    }
};
