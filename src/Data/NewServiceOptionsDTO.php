<?php

declare(strict_types=1);

namespace AhmedEssam\MicroserviceInstaller\Data;

/**
 * New Service Options DTO
 * 
 * Immutable data transfer object for service creation options.
 */
final class NewServiceOptionsDTO
{
    private string $serviceName;
    private int $port;
    private bool $verbose;
    private bool $dryRun;
    private bool $autoDetectPort;
    private bool $generateKeys;
    private bool $interactive;

    public function __construct(
        string $serviceName,
        int $port = 8100,
        bool $verbose = false,
        bool $dryRun = false,
        bool $autoDetectPort = false,
        bool $generateKeys = true,
        bool $interactive = false
    ) {
        $this->serviceName = $serviceName;
        $this->port = $port;
        $this->verbose = $verbose;
        $this->dryRun = $dryRun;
        $this->autoDetectPort = $autoDetectPort;
        $this->generateKeys = $generateKeys;
        $this->interactive = $interactive;
    }

    public function getServiceName(): string
    {
        return $this->serviceName;
    }

    public function getPort(): int
    {
        return $this->port;
    }

    public function isVerbose(): bool
    {
        return $this->verbose;
    }

    public function isDryRun(): bool
    {
        return $this->dryRun;
    }

    public function shouldAutoDetectPort(): bool
    {
        return $this->autoDetectPort;
    }

    public function shouldGenerateKeys(): bool
    {
        return $this->generateKeys;
    }

    public function isInteractive(): bool
    {
        return $this->interactive;
    }

    /**
     * Create a copy with different port
     */
    public function withPort(int $port): self
    {
        return new self(
            $this->serviceName,
            $port,
            $this->verbose,
            $this->dryRun,
            $this->autoDetectPort,
            $this->generateKeys,
            $this->interactive
        );
    }

    /**
     * Create a copy with different service name
     */
    public function withServiceName(string $serviceName): self
    {
        return new self(
            $serviceName,
            $this->port,
            $this->verbose,
            $this->dryRun,
            $this->autoDetectPort,
            $this->generateKeys,
            $this->interactive
        );
    }
}
