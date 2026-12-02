<?php

declare(strict_types=1);

/**
 * This file is part of the Sarif-PHP-Converters package.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Bartlett\Sarif\Converter\Normalizer;

use Bartlett\Sarif\Contract\NormalizerInterface;

use ArrayObject;

use function array_unique;
use function json_decode;
use function sprintf;

use const JSON_THROW_ON_ERROR;

/**
 * extends AbstractNormalizer<AnalysisResult>
 * @author Laurent Laville
 * @since Release 1.19.0
 */
final class StructArmedNormalizer extends AbstractNormalizer
{
    public const URI_PATTERN = 'https://boundwize.github.io/structarmed/available-rules/#%s';

    public function getSupportedFormats(): array
    {
        return [
            NormalizerInterface::FORMAT_JSON,
        ];
    }

    /**
     * @throws \JsonException
     */
    public function normalize($data, string $format, array $context): ?ArrayObject
    {
        if (!$this->isSupportedFormat($format)) {
            return null;
        }

        return new ArrayObject($this->fromJson($data, $mapping = []));
    }

    /**
     * @return array<string, mixed>
     * @throws \JsonException
     */
    private function fromJson(string $data, array $mapping): array
    {
        // $data is already JSON encoded
        $collected = json_decode($data, true, 512, JSON_THROW_ON_ERROR);

        $files = [];
        $errors = [];
        $rules = [];

        foreach ($collected['violations'] ?? [] as $violation) {
            $file = $violation['file'];

            $ruleId = $violation['rule'];
            $helpUri = sprintf(self::URI_PATTERN, $ruleId);

            if (!isset($rules[$ruleId])) {
                $rules[$ruleId] = [
                    'name' => $ruleId,
                    'helpUri' => $helpUri,
                    'properties' => ['frequency' => 0],
                ];
            }
            // provide same information that the 'structarmed analysis --summary' command
            $rules[$ruleId]['properties']['frequency'] += 1;

            $attributes = [
                'ReportingDescriptor.id' => $ruleId,
                'Result.message' => $violation['message'],
                'Region.startLine' => $violation['line'],
                'Result.properties.class' => $violation['class'] ?? '',
                'Result.properties.layer' => $violation['layer'] ?? 'unknown',
            ];

            $errors[$file][] = $attributes;
        }

        return [
            'files' => array_unique($files),
            'errors' => $errors,
            'rules' => $rules,
        ];
    }
}
