<?php

declare(strict_types=1);

namespace AhmedEssam\MicroserviceInstaller\Commands;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Process\Process;
use AhmedEssam\MicroserviceInstaller\Console\Color;
use AhmedEssam\MicroserviceInstaller\Support\Filesystem;

/**
 * Open Service Command
 * 
 * Opens a service in VSCode or file explorer.
 */
final class OpenServiceCommand extends Command
{
    private Filesystem $filesystem;

    public function __construct(Filesystem $filesystem)
    {
        parent::__construct();
        $this->filesystem = $filesystem;
    }

    protected function configure(): void
    {
        $this->setName('open')
            ->setDescription('Open a service in VSCode or file explorer')
            ->addArgument('service', InputArgument::REQUIRED, 'Service name to open');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $serviceName = $input->getArgument('service');
        $servicePath = $this->getServicePath($serviceName);

        if (!$this->filesystem->exists($servicePath)) {
            $output->writeln('');
            $output->writeln(Color::red("✗ Service '{$serviceName}' not found."));
            $output->writeln('');
            return Command::FAILURE;
        }

        $output->writeln('');
        $output->writeln(Color::cyan("Opening '{$serviceName}'..."));

        // Try to open in VSCode first
        if ($this->openInVSCode($servicePath)) {
            $output->writeln(Color::green('✓ Opened in VSCode'));
            $output->writeln('');
            return Command::SUCCESS;
        }

        // Fallback to file explorer
        if ($this->openInExplorer($servicePath)) {
            $output->writeln(Color::green('✓ Opened in file explorer'));
            $output->writeln('');
            return Command::SUCCESS;
        }

        $output->writeln(Color::yellow('⚠ Could not open service automatically.'));
        $output->writeln('  Path: ' . Color::cyan($servicePath));
        $output->writeln('');

        return Command::FAILURE;
    }

    /**
     * Get service path
     */
    private function getServicePath(string $serviceName): string
    {
        $currentDir = getcwd();
        return $currentDir . DIRECTORY_SEPARATOR . $serviceName;
    }

    /**
     * Try to open in VSCode
     */
    private function openInVSCode(string $path): bool
    {
        // Try 'code' command
        $process = new Process(['code', $path]);
        $process->run();

        return $process->isSuccessful();
    }

    /**
     * Try to open in file explorer
     */
    private function openInExplorer(string $path): bool
    {
        if (PHP_OS_FAMILY === 'Windows') {
            $process = new Process(['explorer', $path]);
        } elseif (PHP_OS_FAMILY === 'Darwin') {
            $process = new Process(['open', $path]);
        } else {
            // Linux
            $process = new Process(['xdg-open', $path]);
        }

        $process->run();

        return $process->isSuccessful();
    }
}
