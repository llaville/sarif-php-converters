<?php

declare(strict_types=1);

/**
 * This file is part of the Sarif-PHP-Converters package.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Bartlett\Sarif\Console;

use Composer\InstalledVersions;

use Psr\Container\ContainerInterface;

use Symfony\Component\Console\Application as SymfonyApplication;
use Symfony\Component\Process\Process;

use function dirname;
use function file_exists;
use function sprintf;
use function substr;
use function trim;

/**
 * @author Laurent Laville
 * @since Release 1.9.0
 */
class ApplicationVersion extends SymfonyApplication
{
    protected const APPLICATION_NAME = 'SARIF PHP Converters';
    protected const PACKAGE_NAME = 'bartlett/sarif-php-converters';
    protected const UNKNOWN = 'UNKNOWN';

    /**
     * @var array{
     *     installed_version: string,
     *     pretty_version: string,
     *     long_version: string,
     *     reference: string
     * }
     */
    private array $metadataVersions;

    public function __construct(
        string $name = self::APPLICATION_NAME,
        string $version = self::UNKNOWN,
        // Compatibility with Symfony 8.1.x or greater
        // @see https://github.com/symfony/console/commit/6ecad7f62a8672ba0d419bc69aaf79d7bfee77fc
        ?ContainerInterface $container = null,
    ) {
        $installed = InstalledVersions::getAllRawData()[0];

        // fallback to application version installed (by Composer)
        $installedVersion = $installed['versions'][self::PACKAGE_NAME]['version'] ?? $version;
        $reference = $installed['versions'][self::PACKAGE_NAME]['reference'] ?? '';

        if (self::UNKNOWN === $version) {
            // auto-detect Application Version
            $version = $installedVersion;
        }

        $this->metadataVersions = [
            'installed_version' => $installedVersion,
            'pretty_version' => $this->getPrettyVersion(false, $version, $reference),
            'long_version' => $this->getPrettyVersion(true, $version, $reference),
            'reference' => $reference,
        ];

        parent::__construct($name, $version, $container);
    }

    /**
     * @inheritDoc
     */
    public function getLongVersion(): string
    {
        return $this->metadataVersions['long_version'];
    }

    /**
     * Provide same information, as `sebastian/version` package will do, but without adding extra dependency.
     *
     * @link https://github.com/sebastianbergmann/version
     * @link https://git-scm.com/docs/git-describe
     */
    private function getPrettyVersion(bool $prettified, string $tagVersion, ?string $commitHash = null): string
    {
        $patternString = $prettified ? '%s (%s)' : '%s@%s';

        if (!file_exists(dirname(__DIR__, 2) . '/.git')) {
            if (null === $commitHash) {
                return $tagVersion;
            }
            return sprintf($patternString, $tagVersion, substr($commitHash, 0, 7));
        }

        $process = new Process(['git', 'describe', '--tags', '--exact-match']);
        $process->run();

        $tagVersion = $process->isSuccessful() ? trim($process->getOutput()) : $tagVersion;

        $process = new Process(['git', 'log', '-1', '--no-decorate', '--oneline']);
        $process->run();

        $commitHash = $process->isSuccessful() ? trim($process->getOutput()) : $commitHash;

        return sprintf($patternString, $tagVersion, substr($commitHash, 0, 7));
    }
}
