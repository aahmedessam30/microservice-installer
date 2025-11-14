<?php

declare(strict_types=1);

namespace AhmedEssam\MicroserviceInstaller\Config;

/**
 * User Configuration Data
 * 
 * Represents user preferences stored in ~/.microservice-config
 */
final class UserConfig
{
    private int $defaultPortStart;
    private bool $jwtAutoGenerate;
    private string $templateRepository;
    private bool $autoDetectPort;
    private bool $verboseMode;
    private ?string $editorCommand;
    private array $customReplacements;

    public function __construct(
        int $defaultPortStart = 8100,
        bool $jwtAutoGenerate = true,
        string $templateRepository = 'https://github.com/aahmedessam30/laravel-microservice-template',
        bool $autoDetectPort = false,
        bool $verboseMode = false,
        ?string $editorCommand = null,
        array $customReplacements = []
    ) {
        $this->defaultPortStart = $defaultPortStart;
        $this->jwtAutoGenerate = $jwtAutoGenerate;
        $this->templateRepository = $templateRepository;
        $this->autoDetectPort = $autoDetectPort;
        $this->verboseMode = $verboseMode;
        $this->editorCommand = $editorCommand;
        $this->customReplacements = $customReplacements;
    }

    public function getDefaultPortStart(): int
    {
        return $this->defaultPortStart;
    }

    public function shouldAutoGenerateJwt(): bool
    {
        return $this->jwtAutoGenerate;
    }

    public function getTemplateRepository(): string
    {
        return $this->templateRepository;
    }

    public function shouldAutoDetectPort(): bool
    {
        return $this->autoDetectPort;
    }

    public function isVerboseMode(): bool
    {
        return $this->verboseMode;
    }

    public function getEditorCommand(): ?string
    {
        return $this->editorCommand;
    }

    public function getCustomReplacements(): array
    {
        return $this->customReplacements;
    }

    /**
     * Convert to array for saving
     */
    public function toArray(): array
    {
        return [
            'default_port_start' => $this->defaultPortStart,
            'jwt_auto_generate' => $this->jwtAutoGenerate,
            'template_repository' => $this->templateRepository,
            'auto_detect_port' => $this->autoDetectPort,
            'verbose_mode' => $this->verboseMode,
            'editor_command' => $this->editorCommand,
            'custom_replacements' => $this->customReplacements,
        ];
    }

    /**
     * Create from array
     */
    public static function fromArray(array $data): self
    {
        return new self(
            $data['default_port_start'] ?? 8100,
            $data['jwt_auto_generate'] ?? true,
            $data['template_repository'] ?? 'https://github.com/aahmedessam30/laravel-microservice-template',
            $data['auto_detect_port'] ?? false,
            $data['verbose_mode'] ?? false,
            $data['editor_command'] ?? null,
            $data['custom_replacements'] ?? []
        );
    }
}
