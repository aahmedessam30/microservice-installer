<?php

declare(strict_types=1);

namespace AhmedEssam\MicroserviceInstaller\Services;

use AhmedEssam\MicroserviceInstaller\Support\Filesystem;
use RuntimeException;
use Symfony\Component\Process\Process;
use ZipArchive;

/**
 * Template Cloner Service
 * 
 * Handles cloning the Laravel microservice template repository
 * into the target directory.
 */
final class TemplateCloner
{
    private const TEMPLATE_REPO = 'https://github.com/aahmedessam30/laravel-microservice-template.git';
    private const TEMPLATE_ZIP = 'https://github.com/aahmedessam30/laravel-microservice-template/archive/refs/heads/main.zip';

    private Filesystem $filesystem;

    public function __construct(Filesystem $filesystem)
    {
        $this->filesystem = $filesystem;
    }

    /**
     * Clone the template repository to the target path
     * 
     * @throws RuntimeException
     */
    public function clone(string $targetPath): void
    {
        if ($this->filesystem->exists($targetPath)) {
            throw new RuntimeException("Directory already exists: {$targetPath}");
        }

        // Try git clone first, fallback to zip download
        try {
            $this->runGitClone($targetPath);
            $this->removeGitDirectory($targetPath);
        } catch (RuntimeException $e) {
            // If git clone fails, try downloading as zip
            $this->downloadAndExtractZip($targetPath);
        }
    }

    /**
     * Run git clone command
     * 
     * @throws RuntimeException
     */
    private function runGitClone(string $targetPath): void
    {
        // Get current directory for safe execution
        $currentDir = $this->filesystem->getCurrentDirectory();

        $process = new Process(
            [
                'git',
                'clone',
                '--depth',
                '1',  // Shallow clone for faster download
                self::TEMPLATE_REPO,
                basename($targetPath)
            ],
            $currentDir  // Execute in current directory
        );

        $process->setTimeout(300); // 5 minutes timeout
        $process->run();

        if (!$process->isSuccessful()) {
            throw new RuntimeException(
                "Failed to clone template repository: " . $process->getErrorOutput()
            );
        }
    }

    /**
     * Remove the .git directory to start fresh
     */
    private function removeGitDirectory(string $targetPath): void
    {
        $gitPath = $targetPath . DIRECTORY_SEPARATOR . '.git';

        if ($this->filesystem->exists($gitPath)) {
            $this->filesystem->deleteDirectory($gitPath);
        }
    }

    /**
     * Download and extract template as ZIP (fallback method)
     * 
     * @throws RuntimeException
     */
    private function downloadAndExtractZip(string $targetPath): void
    {
        $tempZip = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'microservice-template-' . uniqid() . '.zip';

        try {
            // Download ZIP file
            $zipContent = @file_get_contents(self::TEMPLATE_ZIP);

            if ($zipContent === false) {
                throw new RuntimeException('Failed to download template ZIP from GitHub');
            }

            file_put_contents($tempZip, $zipContent);

            // Extract ZIP
            $zip = new ZipArchive();

            if ($zip->open($tempZip) !== true) {
                throw new RuntimeException('Failed to open template ZIP file');
            }

            // Create target directory
            $this->filesystem->createDirectory($targetPath);

            // Extract all files
            $zip->extractTo($targetPath);
            $zip->close();

            // Move files from extracted subdirectory to target directory
            $extractedDir = $targetPath . DIRECTORY_SEPARATOR . 'laravel-microservice-template-main';

            if ($this->filesystem->exists($extractedDir)) {
                $this->moveDirectoryContents($extractedDir, $targetPath);
                $this->filesystem->deleteDirectory($extractedDir);
            }
        } finally {
            // Clean up temp file
            if (file_exists($tempZip)) {
                @unlink($tempZip);
            }
        }
    }

    /**
     * Move all contents from source directory to destination
     */
    private function moveDirectoryContents(string $source, string $destination): void
    {
        $items = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($source, \RecursiveDirectoryIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::SELF_FIRST
        );

        foreach ($items as $item) {
            $relativePath = substr($item->getPathname(), strlen($source) + 1);
            $targetPath = $destination . DIRECTORY_SEPARATOR . $relativePath;

            if ($item->isDir()) {
                $this->filesystem->createDirectory($targetPath);
            } else {
                $this->filesystem->copy($item->getPathname(), $targetPath);
            }
        }
    }
}
