<?php

declare(strict_types=1);

namespace AhmedEssam\MicroserviceInstaller\Core;

/**
 * Logger
 * 
 * Simple file-based logger for debugging.
 */
final class Logger
{
    private ?string $logFile;
    private bool $enabled;

    public function __construct(?string $logFile = null, bool $enabled = false)
    {
        $this->logFile = $logFile;
        $this->enabled = $enabled;
    }

    /**
     * Log a message
     */
    public function log(string $message, string $level = 'INFO'): void
    {
        if (!$this->enabled || $this->logFile === null) {
            return;
        }

        $timestamp = date('Y-m-d H:i:s');
        $logEntry = "[{$timestamp}] [{$level}] {$message}" . PHP_EOL;

        file_put_contents($this->logFile, $logEntry, FILE_APPEND);
    }

    /**
     * Log info message
     */
    public function info(string $message): void
    {
        $this->log($message, 'INFO');
    }

    /**
     * Log error message
     */
    public function error(string $message): void
    {
        $this->log($message, 'ERROR');
    }

    /**
     * Log warning message
     */
    public function warning(string $message): void
    {
        $this->log($message, 'WARNING');
    }

    /**
     * Log debug message
     */
    public function debug(string $message): void
    {
        $this->log($message, 'DEBUG');
    }

    /**
     * Enable logging
     */
    public function enable(): void
    {
        $this->enabled = true;
    }

    /**
     * Disable logging
     */
    public function disable(): void
    {
        $this->enabled = false;
    }

    /**
     * Check if logging is enabled
     */
    public function isEnabled(): bool
    {
        return $this->enabled;
    }

    /**
     * Set log file path
     */
    public function setLogFile(string $logFile): void
    {
        $this->logFile = $logFile;
    }
}
