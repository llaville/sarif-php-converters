<?php

declare(strict_types=1);

/**
 * This file is part of the Sarif-PHP-Converters package.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Bartlett\Sarif\Console;

use function sprintf;

/**
 * A console application tool to convert different error reporting standards.
 *
 * @author Laurent Laville
 * @since Release 1.0.0
 */
final class Application extends ApplicationVersion
{
    public function getLongVersion(): string
    {
        return sprintf('%s <info>%s</info>', self::APPLICATION_NAME, parent::getLongVersion());
    }
}
