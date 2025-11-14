<?php

declare(strict_types=1);

namespace AhmedEssam\MicroserviceInstaller\Config;

use Symfony\Component\Yaml\Yaml;

/**
 * Configuration Loader
 * 
 * Loads and saves user configuration from ~/.microservice-config
 */
final class ConfigLoader
{
    private const CONFIG_FILENAME = '.microservice-config';

    /**
     * Load user configuration
     */
    public function load(): UserConfig
    {
        $configPath = $this->getConfigPath();

        if (!file_exists($configPath)) {
            return new UserConfig();
        }

        try {
            $data = Yaml::parseFile($configPath);
            return UserConfig::fromArray($data);
        } catch (\Exception $e) {
            // If config file is corrupted, return default
            return new UserConfig();
        }
    }

    /**
     * Save user configuration
     */
    public function save(UserConfig $config): bool
    {
        $configPath = $this->getConfigPath();

        try {
            $yaml = Yaml::dump($config->toArray(), 4, 2);
            return file_put_contents($configPath, $yaml) !== false;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Check if config file exists
     */
    public function exists(): bool
    {
        return file_exists($this->getConfigPath());
    }

    /**
     * Get config file path
     */
    private function getConfigPath(): string
    {
        $homeDir = $this->getHomeDirectory();
        return $homeDir . DIRECTORY_SEPARATOR . self::CONFIG_FILENAME;
    }

    /**
     * Get user home directory
     */
    private function getHomeDirectory(): string
    {
        // Try multiple methods to get home directory
        if (isset($_SERVER['HOME'])) {
            return $_SERVER['HOME'];
        }

        if (isset($_SERVER['USERPROFILE'])) {
            return $_SERVER['USERPROFILE'];
        }

        if (isset($_SERVER['HOMEDRIVE'], $_SERVER['HOMEPATH'])) {
            return $_SERVER['HOMEDRIVE'] . $_SERVER['HOMEPATH'];
        }

        throw new \RuntimeException('Could not determine home directory.');
    }

    /**
     * Get the full config file path for display
     */
    public function getConfigFilePath(): string
    {
        return $this->getConfigPath();
    }
}
