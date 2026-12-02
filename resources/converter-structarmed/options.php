<?php

declare(strict_types=1);

/**
 * This file is part of the Sarif-PHP-Converters package.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

/**
 * @author Laurent Laville
 * @since Release 1.19.0
 */
return [
    // @link https://graphviz.gitlab.io/docs/attrs/rankdir/
    'graph.rankdir' => 'TB',
    // @link https://plantuml.com/en/color
    'cluster.Bartlett\Sarif\Converter.graph.bgcolor' => 'BurlyWood',
    'cluster.Bartlett\Sarif\Contract.graph.bgcolor' => 'LightSkyBlue',
    'cluster.Bartlett\Sarif\Converter\Source.graph.bgcolor' => 'Bisque',
    'cluster.Bartlett\Sarif\Converter\Normalizer.graph.bgcolor' => 'Bisque',
];
