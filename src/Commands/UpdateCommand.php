<?php

declare(strict_types=1);

namespace AhmedEssam\MicroserviceInstaller\Commands;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Process\Process;
use AhmedEssam\MicroserviceInstaller\Console\Color;

/**
 * Update Command
 * 
 * Updates the installer to the latest version.
 */
final class UpdateCommand extends Command
{
    protected function configure(): void
    {
        $this->setName('update')
            ->setDescription('Update the installer to the latest version');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $output->writeln('');
        $output->writeln(Color::cyan('Checking for updates...'));
        $output->writeln('');

        // Check if installed globally
        if (!$this->isInstalledGlobally()) {
            $output->writeln(Color::yellow('⚠ Installer is not installed globally.'));
            $output->writeln('  To update, run: ' . Color::cyan('composer global update ahmedessam/microservice-installer'));
            $output->writeln('');
            return Command::FAILURE;
        }

        $output->writeln(Color::cyan('Updating installer...'));

        $process = new Process(['composer', 'global', 'update', 'ahmedessam/microservice-installer']);
        $process->setTimeout(300);
        $process->run(function ($type, $buffer) use ($output) {
            $output->write($buffer);
        });

        if ($process->isSuccessful()) {
            $output->writeln('');
            $output->writeln(Color::green('✓ Installer updated successfully!'));
            return Command::SUCCESS;
        }

        $output->writeln('');
        $output->writeln(Color::red('✗ Update failed.'));
        $output->writeln(Color::gray('Error: ' . $process->getErrorOutput()));
        return Command::FAILURE;
    }

    /**
     * Check if installer is installed globally via Composer
     */
    private function isInstalledGlobally(): bool
    {
        $composerHome = getenv('COMPOSER_HOME');

        if (!$composerHome) {
            $home = getenv('HOME') ?: getenv('USERPROFILE');
            $composerHome = $home . DIRECTORY_SEPARATOR . '.composer';
        }

        $globalVendor = $composerHome . DIRECTORY_SEPARATOR . 'vendor';

        return is_dir($globalVendor . DIRECTORY_SEPARATOR . 'ahmedessam' . DIRECTORY_SEPARATOR . 'microservice-installer');
    }
}
