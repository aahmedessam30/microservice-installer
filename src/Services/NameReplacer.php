<?php

declare(strict_types=1);

namespace AhmedEssam\MicroserviceInstaller\Services;

use AhmedEssam\MicroserviceInstaller\Support\Filesystem;

/**
 * Name Replacer Service
 * 
 * Handles replacing template placeholders with actual service names
 * throughout the cloned repository.
 */
final class NameReplacer
{
    private const TEMPLATE_NAME = 'laravel-microservice-template';
    private const TEMPLATE_SERVICE_NAME = 'laravel-microservice';

    private Filesystem $filesystem;

    /**
     * Files that need name replacement
     * 
     * @var array<string>
     */
    private array $targetFiles = [
        'composer.json',
        'README.md',
        'docker-compose.yml',
        '.env.example',
        'config/service.php',
    ];

    public function __construct(Filesystem $filesystem)
    {
        $this->filesystem = $filesystem;
    }

    /**
     * Replace all template names with the actual service name
     */
    public function replace(string $servicePath, string $serviceName): void
    {
        foreach ($this->targetFiles as $file) {
            $filePath = $servicePath . DIRECTORY_SEPARATOR . $file;

            if (!$this->filesystem->exists($filePath)) {
                continue;
            }

            $this->replaceInFile($filePath, $serviceName);
        }
    }

    /**
     * Replace template names in a specific file
     */
    private function replaceInFile(string $filePath, string $serviceName): void
    {
        $content = $this->filesystem->read($filePath);

        // Replace composer package name format (e.g., "your-org/laravel-microservice-template")
        $content = preg_replace(
            '/(["\'])[\w-]+\/' . preg_quote(self::TEMPLATE_NAME, '/') . '(["\'])/i',
            '$1ahmedessam/' . $serviceName . '$2',
            $content
        ) ?? $content;

        // Replace template name (laravel-microservice-template)
        $content = str_replace(self::TEMPLATE_NAME, $serviceName, $content);

        // Replace service name (laravel-microservice)
        $content = str_replace(self::TEMPLATE_SERVICE_NAME, $serviceName, $content);

        // Replace uppercase variants
        $content = str_replace(
            $this->toUpperSnakeCase(self::TEMPLATE_NAME),
            $this->toUpperSnakeCase($serviceName),
            $content
        );

        $this->filesystem->write($filePath, $content);
    }

    /**
     * Convert string to UPPER_SNAKE_CASE
     */
    private function toUpperSnakeCase(string $string): string
    {
        return strtoupper(str_replace('-', '_', $string));
    }
}
