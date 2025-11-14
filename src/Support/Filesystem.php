<?php

declare(strict_types=1);

namespace AhmedEssam\MicroserviceInstaller\Support;

use RuntimeException;

/**
 * Filesystem operations helper
 * 
 * Provides clean, testable filesystem operations for the installer.
 */
final class Filesystem
{
    /**
     * Create a directory recursively
     */
    public function createDirectory(string $path, int $permissions = 0755): void
    {
        if ($this->exists($path)) {
            return;
        }

        if (!mkdir($path, $permissions, true) && !is_dir($path)) {
            throw new RuntimeException("Failed to create directory: {$path}");
        }
    }

    /**
     * Check if a path exists
     */
    public function exists(string $path): bool
    {
        return file_exists($path);
    }

    /**
     * Delete a directory recursively
     */
    public function deleteDirectory(string $path): void
    {
        if (!$this->exists($path)) {
            return;
        }

        if (!is_dir($path)) {
            throw new RuntimeException("Path is not a directory: {$path}");
        }

        $items = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($path, \RecursiveDirectoryIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::CHILD_FIRST
        );

        foreach ($items as $item) {
            $itemPath = $item->getRealPath();

            // On Windows, make files writable before deletion
            if (is_file($itemPath)) {
                @chmod($itemPath, 0777);
            }

            if ($item->isDir()) {
                @rmdir($itemPath);
            } else {
                @unlink($itemPath);
            }
        }

        @rmdir($path);
    }

    /**
     * Write content to a file
     */
    public function write(string $path, string $content): void
    {
        $directory = dirname($path);

        if (!$this->exists($directory)) {
            $this->createDirectory($directory);
        }

        if (file_put_contents($path, $content) === false) {
            throw new RuntimeException("Failed to write file: {$path}");
        }
    }

    /**
     * Read content from a file
     */
    public function read(string $path): string
    {
        if (!$this->exists($path)) {
            throw new RuntimeException("File does not exist: {$path}");
        }

        $content = file_get_contents($path);

        if ($content === false) {
            throw new RuntimeException("Failed to read file: {$path}");
        }

        return $content;
    }

    /**
     * Copy a file
     */
    public function copy(string $source, string $destination): void
    {
        if (!$this->exists($source)) {
            throw new RuntimeException("Source file does not exist: {$source}");
        }

        $directory = dirname($destination);

        if (!$this->exists($directory)) {
            $this->createDirectory($directory);
        }

        if (!copy($source, $destination)) {
            throw new RuntimeException("Failed to copy file from {$source} to {$destination}");
        }
    }

    /**
     * Get all files in a directory recursively
     * 
     * @return array<string>
     */
    public function getAllFiles(string $directory): array
    {
        if (!$this->exists($directory)) {
            return [];
        }

        $files = [];
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($directory, \RecursiveDirectoryIterator::SKIP_DOTS)
        );

        foreach ($iterator as $file) {
            if ($file->isFile()) {
                $files[] = $file->getPathname();
            }
        }

        return $files;
    }

    /**
     * Replace content in a file
     */
    public function replaceInFile(string $path, string $search, string $replace): void
    {
        $content = $this->read($path);
        $newContent = str_replace($search, $replace, $content);
        $this->write($path, $newContent);
    }

    /**
     * Get the current working directory
     */
    public function getCurrentDirectory(): string
    {
        $cwd = getcwd();

        if ($cwd === false) {
            throw new RuntimeException("Failed to get current working directory");
        }

        return $cwd;
    }
}
