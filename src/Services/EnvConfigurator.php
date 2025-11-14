<?php

declare(strict_types=1);

namespace AhmedEssam\MicroserviceInstaller\Services;

use AhmedEssam\MicroserviceInstaller\Support\Filesystem;

/**
 * Environment Configurator Service
 * 
 * Handles creating and configuring .env file from .env.example
 * with service-specific values.
 */
final class EnvConfigurator
{
    private Filesystem $filesystem;

    public function __construct(Filesystem $filesystem)
    {
        $this->filesystem = $filesystem;
    }

    /**
     * Configure .env file for the service
     */
    public function configure(string $servicePath, string $serviceName, int $port): void
    {
        $envExamplePath = $servicePath . DIRECTORY_SEPARATOR . '.env.example';
        $envPath = $servicePath . DIRECTORY_SEPARATOR . '.env';

        if (!$this->filesystem->exists($envExamplePath)) {
            return;
        }

        $content = $this->filesystem->read($envExamplePath);

        // Update service-specific values
        $content = $this->updateServiceName($content, $serviceName);
        $content = $this->updateAppName($content, $serviceName);
        $content = $this->updatePort($content, $port);
        $content = $this->updateDatabase($content, $serviceName);
        $content = $this->updateCache($content, $serviceName);

        // Write to .env
        $this->filesystem->write($envPath, $content);

        // Also update .env.example
        $this->filesystem->write($envExamplePath, $content);
    }

    /**
     * Update SERVICE_NAME in env content
     */
    private function updateServiceName(string $content, string $serviceName): string
    {
        $content = preg_replace(
            '/SERVICE_NAME=.*/i',
            "SERVICE_NAME={$serviceName}",
            $content
        ) ?? $content;

        return $content;
    }

    /**
     * Update APP_NAME in env content
     */
    private function updateAppName(string $content, string $serviceName): string
    {
        $content = preg_replace(
            '/APP_NAME=.*/i',
            "APP_NAME=\"" . $this->toTitleCase($serviceName) . "\"",
            $content
        ) ?? $content;

        return $content;
    }

    /**
     * Update APP_PORT and APP_URL in env content
     */
    private function updatePort(string $content, int $port): string
    {
        // Update APP_PORT
        $content = preg_replace(
            '/APP_PORT=.*/i',
            "APP_PORT={$port}",
            $content
        ) ?? $content;

        // Update APP_URL
        $content = preg_replace(
            '/APP_URL=http:\/\/localhost:\d+/i',
            "APP_URL=http://localhost:{$port}",
            $content
        ) ?? $content;

        return $content;
    }

    /**
     * Update database configuration in env content
     */
    private function updateDatabase(string $content, string $serviceName): string
    {
        $dbName = str_replace('-', '_', $serviceName) . '_db';

        $content = preg_replace(
            '/DB_DATABASE=.*/i',
            "DB_DATABASE={$dbName}",
            $content
        ) ?? $content;

        return $content;
    }

    /**
     * Update cache configuration in env content
     */
    private function updateCache(string $content, string $serviceName): string
    {
        $cachePrefix = str_replace('-', '_', $serviceName) . '_cache';

        $content = preg_replace(
            '/CACHE_PREFIX=.*/i',
            "CACHE_PREFIX={$cachePrefix}",
            $content
        ) ?? $content;

        return $content;
    }

    /**
     * Convert kebab-case to Title Case
     */
    private function toTitleCase(string $string): string
    {
        return ucwords(str_replace('-', ' ', $string));
    }
}
