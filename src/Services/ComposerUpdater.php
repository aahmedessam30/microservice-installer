<?php

declare(strict_types=1);

namespace AhmedEssam\MicroserviceInstaller\Services;

use AhmedEssam\MicroserviceInstaller\Support\Filesystem;

/**
 * Composer Updater Service
 * 
 * Handles updating composer.json with service-specific
 * metadata (name, description).
 */
final class ComposerUpdater
{
    private Filesystem $filesystem;

    public function __construct(Filesystem $filesystem)
    {
        $this->filesystem = $filesystem;
    }

    /**
     * Update composer.json with service-specific values
     */
    public function update(string $servicePath, string $serviceName): void
    {
        $composerPath = $servicePath . DIRECTORY_SEPARATOR . 'composer.json';

        if (!$this->filesystem->exists($composerPath)) {
            return;
        }

        $content = $this->filesystem->read($composerPath);
        $composerData = json_decode($content, true);

        if (!is_array($composerData)) {
            return;
        }

        // Update name
        $composerData['name'] = "ahmedessam/{$serviceName}";

        // Update description
        $composerData['description'] = $this->generateDescription($serviceName);

        // Write back to file with pretty formatting
        $newContent = json_encode($composerData, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        $this->filesystem->write($composerPath, $newContent . PHP_EOL);
    }

    /**
     * Generate a description based on service name
     */
    private function generateDescription(string $serviceName): string
    {
        $readableName = ucwords(str_replace('-', ' ', $serviceName));
        return "{$readableName} - Laravel Microservice";
    }
}
