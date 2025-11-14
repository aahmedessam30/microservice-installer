<?php

declare(strict_types=1);

namespace AhmedEssam\MicroserviceInstaller\Support;

use Symfony\Component\Console\Output\OutputInterface;

/**
 * Console output helper
 * 
 * Provides clean, formatted console output with colors and styles.
 */
final class ConsolePrinter
{
    private OutputInterface $output;

    public function __construct(OutputInterface $output)
    {
        $this->output = $output;
    }

    /**
     * Print a success message
     */
    public function success(string $message): void
    {
        $this->output->writeln("<info>✓ {$message}</info>");
    }

    /**
     * Print an error message
     */
    public function error(string $message): void
    {
        $this->output->writeln("<error>✗ {$message}</error>");
    }

    /**
     * Print an info message
     */
    public function info(string $message): void
    {
        $this->output->writeln("<comment>{$message}</comment>");
    }

    /**
     * Print a plain message
     */
    public function line(string $message = ''): void
    {
        $this->output->writeln($message);
    }

    /**
     * Print a step message
     */
    public function step(string $message): void
    {
        $this->output->writeln("<fg=cyan>→ {$message}</>");
    }

    /**
     * Print a warning message
     */
    public function warning(string $message): void
    {
        $this->output->writeln("<fg=yellow>⚠ {$message}</>");
    }

    /**
     * Print a section header
     */
    public function section(string $title): void
    {
        $this->line();
        $this->output->writeln("<fg=cyan;options=bold>=== {$title} ===</>");
        $this->line();
    }

    /**
     * Print verbose message (only if verbose mode is enabled)
     */
    public function verbose(string $message, bool $isVerbose): void
    {
        if ($isVerbose) {
            $this->output->writeln("<fg=gray>  [verbose] {$message}</>");
        }
    }

    /**
     * Print the final success message with next steps
     */
    public function printSuccessMessage(string $serviceName, string $servicePath): void
    {
        $this->line();
        $this->line('<fg=green;options=bold>-------------------------------------------</>');
        $this->success("Microservice \"{$serviceName}\" created successfully!");
        $this->line('<fg=green;options=bold>-------------------------------------------</>');
        $this->line();
        $this->line('<options=bold>Next steps:</>');
        $this->line("  <fg=cyan>cd {$serviceName}</>");
        $this->line("  <fg=cyan>composer install</>");
        $this->line("  <fg=cyan>php artisan key:generate</>");
        $this->line("  <fg=cyan>docker-compose up -d</>");
        $this->line();
    }
}