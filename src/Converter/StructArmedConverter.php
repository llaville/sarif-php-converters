<?php

declare(strict_types=1);

/**
 * This file is part of the Sarif-PHP-Converters package.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Bartlett\Sarif\Converter;

/**
 * @author Laurent Laville
 * @since Release 1.19.0
 */
class StructArmedConverter extends AbstractConverter
{
    public function configure(array $options = []): void
    {
        $this->toolName ??= 'StructArmed';
        $this->toolShortDescription ??= 'PHP architecture guards';
        $this->toolFullDescription ??= 'Configurable PHP architecture guards — define your layers and rules, then keep them enforced.';
        $this->toolInformationUri ??= 'https://github.com/boundwize/structarmed';
        $this->toolComposerPackage ??= 'boundwize/structarmed';

        $options['include_code_snippets'] = false;

        // @see https://github.com/llaville/sarif-php-converters/issues/1
        $options['default_result_level_if_empty'] ??= 'error';

        parent::configure($options);
    }
}
