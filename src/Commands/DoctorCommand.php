<?php

declare(strict_types=1);

namespace AhmedEssam\MicroserviceInstaller\Commands;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Process\Process;
use AhmedEssam\MicroserviceInstaller\Console\Color;
use AhmedEssam\MicroserviceInstaller\Console\TablePrinter;

/**
 * Doctor Command
 * 
 * Checks system requirements and configuration.
 */
final class DoctorCommand extends Command
{
    protected function configure(): void
    {
        $this->setName('doctor')
            ->setDescription('Check system requirements and configuration');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $output->writeln('');
        $output->writeln(Color::bold('Running System Diagnostics...'));
        $output->writeln('');

        $checks = [
            'PHP Version' => $this->checkPhpVersion(),
            'PHP Extensions' => $this->checkPhpExtensions(),
            'Composer' => $this->checkComposer(),
            'Git' => $this->checkGit(),
            'Docker' => $this->checkDocker(),
            'Docker Running' => $this->checkDockerRunning(),
            'OpenSSL' => $this->checkOpenssl(),
            'Write Permissions' => $this->checkWritePermissions(),
            'Template Repository' => $this->checkTemplateRepository(),
        ];

        $this->printResults($output, $checks);

        $allPassed = !in_array(false, $checks, true);

        $output->writeln('');

        if ($allPassed) {
            $output->writeln(Color::green('✓ All checks passed! System is ready.'));
            return Command::SUCCESS;
        }

        $output->writeln(Color::red('✗ Some checks failed. Please fix the issues above.'));
        return Command::FAILURE;
    }

    /**
     * Check PHP version
     */
    private function checkPhpVersion(): bool
    {
        return version_compare(PHP_VERSION, '8.2.0', '>=');
    }

    /**
     * Check required PHP extensions
     */
    private function checkPhpExtensions(): bool
    {
        $required = ['json', 'zip', 'openssl'];

        foreach ($required as $ext) {
            if (!extension_loaded($ext)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Check if Composer is installed
     */
    private function checkComposer(): bool
    {
        return $this->commandExists('composer');
    }

    /**
     * Check if Git is installed
     */
    private function checkGit(): bool
    {
        return $this->commandExists('git');
    }

    /**
     * Check if Docker is installed
     */
    private function checkDocker(): bool
    {
        return $this->commandExists('docker');
    }

    /**
     * Check if Docker daemon is running
     */
    private function checkDockerRunning(): bool
    {
        if (!$this->commandExists('docker')) {
            return false;
        }

        $process = new Process(['docker', 'ps']);
        $process->run();

        return $process->isSuccessful();
    }

    /**
     * Check if OpenSSL is installed
     */
    private function checkOpenssl(): bool
    {
        return $this->commandExists('openssl') || extension_loaded('openssl');
    }

    /**
     * Check write permissions in current directory
     */
    private function checkWritePermissions(): bool
    {
        $testFile = getcwd() . DIRECTORY_SEPARATOR . '.microservice-write-test';

        try {
            $result = @file_put_contents($testFile, 'test');

            if ($result !== false) {
                @unlink($testFile);
                return true;
            }

            return false;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Check if template repository is accessible
     */
    private function checkTemplateRepository(): bool
    {
        $url = 'https://github.com/aahmedessam30/laravel-microservice-template';

        $headers = @get_headers($url);

        return $headers !== false && str_contains($headers[0], '200');
    }

    /**
     * Check if command exists
     */
    private function commandExists(string $command): bool
    {
        $process = PHP_OS_FAMILY === 'Windows'
            ? new Process(['where', $command])
            : new Process(['which', $command]);

        $process->run();

        return $process->isSuccessful();
    }

    /**
     * Print results in table format
     */
    private function printResults(OutputInterface $output, array $checks): void
    {
        $tablePrinter = new TablePrinter($output);

        $rows = [];

        foreach ($checks as $check => $passed) {
            $status = $passed
                ? Color::green('✓ PASSED')
                : Color::red('✗ FAILED');

            $rows[] = [$check, $status];
        }

        $tablePrinter->print(['Check', 'Status'], $rows);
    }
}
