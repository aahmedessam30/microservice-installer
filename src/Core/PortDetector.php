<?php

declare(strict_types=1);

namespace AhmedEssam\MicroserviceInstaller\Core;

/**
 * Port Detector
 * 
 * Detects available ports by scanning existing services.
 */
final class PortDetector
{
    private const PORT_RANGE_START = 8000;
    private const PORT_RANGE_END = 9000;

    /**
     * Find next available port starting from given port
     */
    public function findAvailablePort(int $startPort = self::PORT_RANGE_START): int
    {
        $usedPorts = $this->getUsedPorts();

        for ($port = $startPort; $port <= self::PORT_RANGE_END; $port++) {
            if (!in_array($port, $usedPorts, true)) {
                return $port;
            }
        }

        // If all ports in range are used, return first port after range
        return self::PORT_RANGE_END + 1;
    }

    /**
     * Get all ports currently in use by services in current directory
     */
    private function getUsedPorts(): array
    {
        $ports = [];
        $currentDir = getcwd();

        if (!$currentDir) {
            return $ports;
        }

        // Scan for .env files in subdirectories
        $directories = glob($currentDir . '/*', GLOB_ONLYDIR);

        if ($directories === false) {
            return $ports;
        }

        foreach ($directories as $dir) {
            $envFile = $dir . DIRECTORY_SEPARATOR . '.env';

            if (file_exists($envFile)) {
                $port = $this->extractPortFromEnvFile($envFile);

                if ($port !== null) {
                    $ports[] = $port;
                }
            }
        }

        return $ports;
    }

    /**
     * Extract APP_PORT value from .env file
     */
    private function extractPortFromEnvFile(string $envFile): ?int
    {
        $content = file_get_contents($envFile);

        if ($content === false) {
            return null;
        }

        // Match APP_PORT=8100 pattern
        if (preg_match('/^APP_PORT=(\d+)$/m', $content, $matches)) {
            return (int) $matches[1];
        }

        return null;
    }

    /**
     * Check if a specific port is available
     */
    public function isPortAvailable(int $port): bool
    {
        $usedPorts = $this->getUsedPorts();
        return !in_array($port, $usedPorts, true);
    }

    /**
     * Get list of all used ports with their service names
     */
    public function getPortMap(): array
    {
        $portMap = [];
        $currentDir = getcwd();

        if (!$currentDir) {
            return $portMap;
        }

        $directories = glob($currentDir . '/*', GLOB_ONLYDIR);

        if ($directories === false) {
            return $portMap;
        }

        foreach ($directories as $dir) {
            $envFile = $dir . DIRECTORY_SEPARATOR . '.env';

            if (file_exists($envFile)) {
                $port = $this->extractPortFromEnvFile($envFile);
                $serviceName = basename($dir);

                if ($port !== null) {
                    $portMap[$port] = $serviceName;
                }
            }
        }

        return $portMap;
    }
}
