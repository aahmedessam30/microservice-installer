<?php

declare(strict_types=1);

namespace AhmedEssam\MicroserviceInstaller\Commands;

use AhmedEssam\MicroserviceInstaller\Services\ComposerUpdater;
use AhmedEssam\MicroserviceInstaller\Services\DockerConfigurator;
use AhmedEssam\MicroserviceInstaller\Services\EnvConfigurator;
use AhmedEssam\MicroserviceInstaller\Services\KeyGenerator;
use AhmedEssam\MicroserviceInstaller\Services\NameReplacer;
use AhmedEssam\MicroserviceInstaller\Services\TemplateCloner;
use AhmedEssam\MicroserviceInstaller\Services\SummaryBuilder;
use AhmedEssam\MicroserviceInstaller\Support\ConsolePrinter;
use AhmedEssam\MicroserviceInstaller\Support\Filesystem;
use AhmedEssam\MicroserviceInstaller\Console\InteractivePrompt;
use AhmedEssam\MicroserviceInstaller\Console\Color;
use AhmedEssam\MicroserviceInstaller\Config\ConfigLoader;
use AhmedEssam\MicroserviceInstaller\Core\PortDetector;
use AhmedEssam\MicroserviceInstaller\Core\NameValidator;
use AhmedEssam\MicroserviceInstaller\Core\TemplateVersion;
use AhmedEssam\MicroserviceInstaller\Core\Logger;
use AhmedEssam\MicroserviceInstaller\Data\NewServiceOptionsDTO;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Throwable;

/**
 * New Service Command (V2)
 * 
 * Creates a new microservice from the template repository with advanced features.
 * 
 * Usage: microservice new [service-name] [--port=8000] [--verbose] [--dry-run]
 */
final class NewServiceCommand extends Command
{
    private const DEFAULT_PORT = 8100;
    private const TEMPLATE_URL = 'https://github.com/aahmedessam30/laravel-microservice-template';

    protected function configure(): void
    {
        $this->setName('new')
            ->setDescription('Create a new Laravel microservice')
            ->addArgument(
                'name',
                InputArgument::OPTIONAL,
                'The name of the microservice (e.g., auth-service)'
            )
            ->addOption(
                'port',
                'p',
                InputOption::VALUE_OPTIONAL,
                'The port number for the service',
                null
            )
            ->addOption(
                'dry-run',
                null,
                InputOption::VALUE_NONE,
                'Preview changes without creating files'
            )
            ->addOption(
                'auto-port',
                null,
                InputOption::VALUE_NONE,
                'Automatically detect next available port'
            )
            ->addOption(
                'no-keys',
                null,
                InputOption::VALUE_NONE,
                'Skip JWT key generation'
            );
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        // Display banner
        $this->displayBanner($output);

        $filesystem = new Filesystem();
        $printer = new ConsolePrinter($output);
        $configLoader = new ConfigLoader();
        $portDetector = new PortDetector();
        $nameValidator = new NameValidator();
        $logger = new Logger(null, false);

        try {
            // Load user config
            $config = $configLoader->load();

            // Check if verbose mode is enabled via Symfony's -v flag
            $isVerbose = $output->isVerbose();

            // Build options DTO
            $options = $this->buildOptions($input, $output, $config, $portDetector, $nameValidator, $isVerbose);

            // Dry-run mode: show preview and exit
            if ($options->isDryRun()) {
                $this->showDryRunPreview($output, $options);
                return Command::SUCCESS;
            }

            // Create service
            $this->createService($options, $filesystem, $printer, $logger);

            $printer->printSuccessMessage($options->getServiceName(), $options->getServiceName());

            return Command::SUCCESS;
        } catch (Throwable $exception) {
            $printer->error($exception->getMessage());
            return Command::FAILURE;
        }
    }

    /**
     * Display ASCII banner
     */
    private function displayBanner(OutputInterface $output): void
    {
        $output->writeln('');
        $output->writeln('<fg=cyan>     ██╗     ███╗   ███╗███████╗</>');
        $output->writeln('<fg=cyan>     ██║     ████╗ ████║██╔════╝</>');
        $output->writeln('<fg=cyan>     ██║     ██╔████╔██║███████╗</>');
        $output->writeln('<fg=cyan>     ██║     ██║╚██╔╝██║╚════██║</>');
        $output->writeln('<fg=cyan>     ███████╗██║ ╚═╝ ██║███████║</>');
        $output->writeln('<fg=cyan>     ╚══════╝╚═╝     ╚═╝╚══════╝</>');
        $output->writeln('<fg=green>    Laravel Microservice Installer</>');
        $output->writeln('<fg=green>           by Ahmed Essam</>');
        $output->writeln('<fg=green>              v1.0.0</>');
    }

    /**
     * Build options DTO from input
     */
    private function buildOptions(
        InputInterface $input,
        OutputInterface $output,
        $config,
        PortDetector $portDetector,
        NameValidator $nameValidator,
        bool $isVerbose
    ): NewServiceOptionsDTO {
        $interactive = empty($input->getArgument('name'));
        $verbose = $isVerbose || $config->isVerboseMode();
        $dryRun = $input->getOption('dry-run');
        $autoPort = $input->getOption('auto-port') || $config->shouldAutoDetectPort();
        $generateKeys = !$input->getOption('no-keys') && $config->shouldAutoGenerateJwt();

        // Get service name (interactive or argument)
        if ($interactive) {
            $prompt = new InteractivePrompt($input, $output, $this->getHelper('question'));
            $serviceName = $prompt->askServiceName();
        } else {
            $serviceName = $input->getArgument('name');
            $nameValidator->validate($serviceName);
        }

        // Get port (interactive, auto-detect, option, or default)
        if ($interactive) {
            $prompt = new InteractivePrompt($input, $output, $this->getHelper('question'));
            $defaultPort = $autoPort ? $portDetector->findAvailablePort($config->getDefaultPortStart()) : $config->getDefaultPortStart();
            $port = $prompt->askPort($defaultPort);
        } elseif ($autoPort) {
            $port = $portDetector->findAvailablePort($config->getDefaultPortStart());
        } else {
            $portOption = $input->getOption('port');
            $port = $portOption !== null ? (int) $portOption : $config->getDefaultPortStart();
        }

        return new NewServiceOptionsDTO(
            $serviceName,
            $port,
            $verbose,
            $dryRun,
            $autoPort,
            $generateKeys,
            $interactive
        );
    }

    /**
     * Show dry-run preview
     */
    private function showDryRunPreview(OutputInterface $output, NewServiceOptionsDTO $options): void
    {
        $output->writeln('');
        $summaryBuilder = new SummaryBuilder();
        $summary = $summaryBuilder->build($options, self::TEMPLATE_URL);
        $output->writeln($summary);
        $output->writeln(Color::yellow('Run without --dry-run to create the service.'));
        $output->writeln('');
    }

    /**
     * Create the microservice
     */
    private function createService(
        NewServiceOptionsDTO $options,
        Filesystem $filesystem,
        ConsolePrinter $printer,
        Logger $logger
    ): void {
        $serviceName = $options->getServiceName();
        $port = $options->getPort();
        $printer->section("Creating Microservice: {$serviceName}");
        $printer->verbose("Verbose mode enabled", $options->isVerbose());
        $printer->verbose("Port: {$port}", $options->isVerbose());

        // Get current working directory
        $currentDirectory = $filesystem->getCurrentDirectory();
        $servicePath = $currentDirectory . DIRECTORY_SEPARATOR . $serviceName;

        $logger->info("Starting service creation: {$serviceName}");

        // Step 1: Clone template
        $printer->step('Cloning template repository...');
        $printer->verbose("Template URL: " . self::TEMPLATE_URL, $options->isVerbose());
        $cloner = new TemplateCloner($filesystem);
        $cloner->clone($servicePath);
        $printer->success('Template cloned successfully');
        $printer->line();
        $logger->info("Template cloned to: {$servicePath}");

        // Step 2: Replace names
        $printer->step('Replacing template placeholders...');
        $replacer = new NameReplacer($filesystem);
        $replacer->replace($servicePath, $serviceName);
        $printer->success('Placeholders replaced');
        $printer->line();
        $logger->info("Placeholders replaced with: {$serviceName}");

        // Step 3: Configure Docker
        $printer->step('Configuring Docker setup...');
        $dockerConfigurator = new DockerConfigurator($filesystem);
        $dockerConfigurator->configure($servicePath, $serviceName, $port);
        $printer->success('Docker configuration updated');
        $printer->line();
        $logger->info("Docker configured with port: {$port}");

        // Step 4: Configure environment
        $printer->step('Configuring environment...');
        $envConfigurator = new EnvConfigurator($filesystem);
        $envConfigurator->configure($servicePath, $serviceName, $port);
        $printer->success('Environment configured');
        $printer->line();
        $logger->info("Environment file created");

        // Step 5: Update composer.json
        $printer->step('Updating composer.json...');
        $composerUpdater = new ComposerUpdater($filesystem);
        $composerUpdater->update($servicePath, $serviceName);
        $printer->success('Composer metadata updated');
        $printer->line();
        $logger->info("Composer.json updated");

        // Step 6: Generate JWT keys
        if ($options->shouldGenerateKeys()) {
            $printer->step('Generating JWT keys...');
            $keyGenerator = new KeyGenerator($filesystem);

            try {
                $keyGenerator->generate($servicePath);
                $printer->success('JWT keys generated');
                $printer->line();
                $logger->info("JWT keys generated successfully");
            } catch (\Exception $e) {
                $printer->warning('Could not generate JWT keys: ' . $e->getMessage());
                $printer->info('You can generate them later with: openssl genrsa -out keys/private.pem 2048');
                $printer->line();
                $logger->error("JWT key generation failed: " . $e->getMessage());
            }
        } else {
            $printer->info('Skipping JWT key generation (--no-keys)');
            $printer->line();
        }

        // Step 7: Update config/service.php
        $printer->step('Updating service configuration...');
        $this->updateServiceConfig($servicePath, $serviceName, $filesystem);
        $printer->success('Service configuration updated');
        $logger->info("Service configuration updated");

        // Step 8: Save version information
        $templateVersion = new TemplateVersion($filesystem);
        $templateVersion->save($servicePath, self::TEMPLATE_URL, date('Y-m-d H:i:s'));
        $printer->verbose("Version information saved", $options->isVerbose());
        $logger->info("Version information saved");
    }

    /**
     * Update config/service.php with default values
     */
    private function updateServiceConfig(
        string $servicePath,
        string $serviceName,
        Filesystem $filesystem
    ): void {
        $configPath = $servicePath . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'service.php';

        if (!$filesystem->exists($configPath)) {
            return;
        }

        $content = $filesystem->read($configPath);

        // Update default service_name
        $content = preg_replace(
            "/'service_name'\s*=>\s*env\('SERVICE_NAME',\s*'[^']*'\)/",
            "'service_name' => env('SERVICE_NAME', '{$serviceName}')",
            $content
        ) ?? $content;

        $filesystem->write($configPath, $content);
    }
}