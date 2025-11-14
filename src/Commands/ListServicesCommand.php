<?php

declare(strict_types=1);

namespace AhmedEssam\MicroserviceInstaller\Commands;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Process\Process;
use AhmedEssam\MicroserviceInstaller\Console\Color;
use AhmedEssam\MicroserviceInstaller\Console\TablePrinter;
use AhmedEssam\MicroserviceInstaller\Core\TemplateVersion;
use AhmedEssam\MicroserviceInstaller\Support\Filesystem;

/**
 * List Services Command
 * 
 * Lists all microservices in the current directory.
 */
final class ListServicesCommand extends Command
{
    private Filesystem $filesystem;
    private TemplateVersion $templateVersion;

    public function __construct(Filesystem $filesystem, TemplateVersion $templateVersion)
    {
        parent::__construct();
        $this->filesystem = $filesystem;
        $this->templateVersion = $templateVersion;
    }

    protected function configure(): void
    {
        $this->setName('list')
            ->setDescription('List all microservices in the current directory');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $output->writeln('');
        $output->writeln(Color::bold('Microservices in current directory:'));
        $output->writeln('');

        $services = $this->discoverServices();

        if (empty($services)) {
            $output->writeln(Color::yellow('No microservices found in current directory.'));
            $output->writeln('');
            return Command::SUCCESS;
        }

        $this->printServicesTable($output, $services);

        $output->writeln('');
        $output->writeln(Color::gray('Total: ' . count($services) . ' service(s)'));
        $output->writeln('');

        return Command::SUCCESS;
    }

    /**
     * Discover services in current directory
     */
    private function discoverServices(): array
    {
        $services = [];
        $currentDir = getcwd();

        if (!$currentDir) {
            return $services;
        }

        $directories = glob($currentDir . '/*', GLOB_ONLYDIR);

        if ($directories === false) {
            return $services;
        }

        foreach ($directories as $dir) {
            if ($this->isLaravelProject($dir)) {
                $serviceName = basename($dir);
                $services[] = [
                    'name' => $serviceName,
                    'path' => $dir,
                    'port' => $this->getServicePort($dir),
                    'status' => $this->getServiceStatus($serviceName),
                ];
            }
        }

        return $services;
    }

    /**
     * Check if directory is a Laravel project
     */
    private function isLaravelProject(string $dir): bool
    {
        // Check for Laravel indicators
        $indicators = [
            'artisan',
            'composer.json',
            'app' . DIRECTORY_SEPARATOR . 'Http' . DIRECTORY_SEPARATOR . 'Kernel.php',
        ];

        foreach ($indicators as $indicator) {
            if ($this->filesystem->exists($dir . DIRECTORY_SEPARATOR . $indicator)) {
                return true;
            }
        }

        // Check for .service-version file (created by our installer)
        return $this->templateVersion->exists($dir);
    }

    /**
     * Get service port from .env file
     */
    private function getServicePort(string $dir): ?int
    {
        $envFile = $dir . DIRECTORY_SEPARATOR . '.env';

        if (!$this->filesystem->exists($envFile)) {
            return null;
        }

        $content = $this->filesystem->read($envFile);

        if (preg_match('/^APP_PORT=(\d+)$/m', $content, $matches)) {
            return (int) $matches[1];
        }

        return null;
    }

    /**
     * Get service Docker status
     */
    private function getServiceStatus(string $serviceName): string
    {
        // Check if Docker containers are running
        $process = new Process(['docker', 'ps', '--filter', "name={$serviceName}", '--format', '{{.Names}}']);
        $process->run();

        if ($process->isSuccessful() && !empty(trim($process->getOutput()))) {
            return Color::green('Running');
        }

        return Color::gray('Stopped');
    }

    /**
     * Print services table
     */
    private function printServicesTable(OutputInterface $output, array $services): void
    {
        $tablePrinter = new TablePrinter($output);

        $rows = [];

        foreach ($services as $service) {
            $rows[] = [
                $service['name'],
                $service['port'] !== null ? (string) $service['port'] : Color::gray('N/A'),
                $service['status'],
                $service['path'],
            ];
        }

        $tablePrinter->print(['Name', 'Port', 'Status', 'Path'], $rows);
    }
}
