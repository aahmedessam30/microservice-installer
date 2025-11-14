<?php

declare(strict_types=1);

namespace AhmedEssam\MicroserviceInstaller\Core;

/**
 * Path Resolver
 * 
 * Resolves and normalizes file paths.
 */
final class PathResolver
{
    /**
     * Resolve absolute path from relative path
     */
    public function resolve(string $path): string
    {
        if ($this->isAbsolute($path)) {
            return $this->normalize($path);
        }

        $currentDir = getcwd();

        if ($currentDir === false) {
            throw new \RuntimeException('Could not determine current directory.');
        }

        return $this->normalize($currentDir . DIRECTORY_SEPARATOR . $path);
    }

    /**
     * Check if path is absolute
     */
    public function isAbsolute(string $path): bool
    {
        // Windows: C:\ or \\
        if (PHP_OS_FAMILY === 'Windows') {
            return preg_match('/^[a-zA-Z]:\\\\/', $path) === 1 || str_starts_with($path, '\\\\');
        }

        // Unix: /
        return str_starts_with($path, '/');
    }

    /**
     * Normalize path separators
     */
    public function normalize(string $path): string
    {
        // Convert all separators to platform-specific
        $path = str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $path);

        // Remove duplicate separators
        $path = preg_replace('#' . preg_quote(DIRECTORY_SEPARATOR, '#') . '+#', DIRECTORY_SEPARATOR, $path);

        return $path;
    }

    /**
     * Get relative path from base to target
     */
    public function relative(string $from, string $to): string
    {
        $from = $this->normalize($from);
        $to = $this->normalize($to);

        $fromParts = explode(DIRECTORY_SEPARATOR, $from);
        $toParts = explode(DIRECTORY_SEPARATOR, $to);

        // Find common base
        $commonLength = 0;
        $minLength = min(count($fromParts), count($toParts));

        for ($i = 0; $i < $minLength; $i++) {
            if ($fromParts[$i] === $toParts[$i]) {
                $commonLength++;
            } else {
                break;
            }
        }

        // Build relative path
        $upLevels = count($fromParts) - $commonLength;
        $relativeParts = array_fill(0, $upLevels, '..');
        $relativeParts = array_merge($relativeParts, array_slice($toParts, $commonLength));

        return implode(DIRECTORY_SEPARATOR, $relativeParts);
    }

    /**
     * Join path segments
     */
    public function join(string ...$segments): string
    {
        return $this->normalize(implode(DIRECTORY_SEPARATOR, $segments));
    }
}
