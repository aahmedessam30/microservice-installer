<?php

declare(strict_types=1);

namespace AhmedEssam\MicroserviceInstaller\Core;

/**
 * Name Validator
 * 
 * Validates service names according to rules.
 */
final class NameValidator
{
    private const PATTERN = '/^[a-z0-9]+(?:-[a-z0-9]+)*$/';

    /**
     * Validate service name
     * 
     * @throws \InvalidArgumentException
     */
    public function validate(string $name): void
    {
        if (empty($name)) {
            throw new \InvalidArgumentException('Service name cannot be empty.');
        }

        if (!preg_match(self::PATTERN, $name)) {
            throw new \InvalidArgumentException(
                'Service name must be lowercase, contain only letters, numbers, and hyphens, ' .
                    'and cannot start or end with a hyphen.'
            );
        }
    }

    /**
     * Check if name is valid without throwing exception
     */
    public function isValid(string $name): bool
    {
        try {
            $this->validate($name);
            return true;
        } catch (\InvalidArgumentException $e) {
            return false;
        }
    }

    /**
     * Sanitize name by removing invalid characters
     */
    public function sanitize(string $name): string
    {
        // Convert to lowercase
        $name = strtolower($name);

        // Replace spaces and underscores with hyphens
        $name = str_replace(['_', ' '], '-', $name);

        // Remove all characters except letters, numbers, and hyphens
        $name = preg_replace('/[^a-z0-9-]/', '', $name);

        // Remove consecutive hyphens
        $name = preg_replace('/-+/', '-', $name);

        // Remove leading and trailing hyphens
        $name = trim($name, '-');

        return $name;
    }
}
