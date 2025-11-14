<?php

declare(strict_types=1);

namespace AhmedEssam\MicroserviceInstaller\Services;

use AhmedEssam\MicroserviceInstaller\Support\Filesystem;

/**
 * Docker Configurator Service
 * 
 * Handles updating docker-compose.yml with service-specific
 * configuration including container names and ports.
 */
final class DockerConfigurator
{
    private Filesystem $filesystem;

    public function __construct(Filesystem $filesystem)
    {
        $this->filesystem = $filesystem;
    }

    /**
     * Configure docker-compose.yml for the service
     */
    public function configure(string $servicePath, string $serviceName, int $port): void
    {
        $dockerComposePath = $servicePath . DIRECTORY_SEPARATOR . 'docker-compose.yml';

        if (!$this->filesystem->exists($dockerComposePath)) {
            return;
        }

        $content = $this->filesystem->read($dockerComposePath);

        // Update container names
        $content = $this->updateContainerNames($content, $serviceName);

        // Update port mapping
        $content = $this->updatePorts($content, $port);

        // Update volume names
        $content = $this->updateVolumeNames($content, $serviceName);

        $this->filesystem->write($dockerComposePath, $content);
    }

    /**
     * Update container names in docker-compose.yml
     */
    private function updateContainerNames(string $content, string $serviceName): string
    {
        // Replace container_name directives with common patterns
        $patterns = [
            '/container_name:\s*[\w-]+-(php|nginx|mysql|redis|app)/i' => "container_name: {$serviceName}-$1",
            '/container_name:\s*microservice-(php|nginx|mysql|redis|app)/i' => "container_name: {$serviceName}-$1",
        ];

        foreach ($patterns as $pattern => $replacement) {
            $content = preg_replace($pattern, $replacement, $content) ?? $content;
        }

        return $content;
    }

    /**
     * Update port mappings in docker-compose.yml
     */
    private function updatePorts(string $content, int $port): string
    {
        // Replace port mapping (e.g., "8000:80" -> "8001:80")
        $content = preg_replace(
            '/["\']\d+:80["\']/i',
            "\"$port:80\"",
            $content
        ) ?? $content;

        return $content;
    }

    /**
     * Update volume names in docker-compose.yml
     */
    private function updateVolumeNames(string $content, string $serviceName): string
    {
        // Replace volume names (e.g., "laravel-microservice-mysql-data" -> "auth-service-mysql-data")
        $content = preg_replace(
            '/[\w-]+-mysql-data/',
            "{$serviceName}-mysql-data",
            $content
        ) ?? $content;

        return $content;
    }
}
