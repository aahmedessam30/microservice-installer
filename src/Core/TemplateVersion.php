<?php

declare(strict_types=1);

namespace AhmedEssam\MicroserviceInstaller\Core;

use AhmedEssam\MicroserviceInstaller\Support\Filesystem;

/**
 * Template Version Manager
 * 
 * Manages version locking for template versions.
 */
final class TemplateVersion
{
    public const VERSION = '1.0.0';
    private const VERSION_FILE = '.service-version';
    private Filesystem $filesystem;

    public function __construct(Filesystem $filesystem)
    {
        $this->filesystem = $filesystem;
    }

    /**
     * Save version information to service directory
     */
    public function save(string $servicePath, string $templateUrl, string $createdAt): void
    {
        $versionFile = $servicePath . DIRECTORY_SEPARATOR . self::VERSION_FILE;

        $versionData = [
            'template_url' => $templateUrl,
            'created_at' => $createdAt,
            'installer_version' => $this->getInstallerVersion(),
        ];

        $content = json_encode($versionData, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        $this->filesystem->write($versionFile, $content);
    }

    /**
     * Load version information from service directory
     */
    public function load(string $servicePath): ?array
    {
        $versionFile = $servicePath . DIRECTORY_SEPARATOR . self::VERSION_FILE;

        if (!$this->filesystem->exists($versionFile)) {
            return null;
        }

        $content = $this->filesystem->read($versionFile);
        $data = json_decode($content, true);

        return is_array($data) ? $data : null;
    }

    /**
     * Check if service has version file
     */
    public function exists(string $servicePath): bool
    {
        $versionFile = $servicePath . DIRECTORY_SEPARATOR . self::VERSION_FILE;
        return $this->filesystem->exists($versionFile);
    }

    /**
     * Get installer version
     */
    private function getInstallerVersion(): string
    {
        // This will be read from MicroserviceInstaller::VERSION
        return '2.0.0';
    }

    /**
     * Get version file name
     */
    public static function getVersionFileName(): string
    {
        return self::VERSION_FILE;
    }
}