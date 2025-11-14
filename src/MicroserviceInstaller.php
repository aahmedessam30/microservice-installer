<?php

declare(strict_types=1);

namespace AhmedEssam\MicroserviceInstaller;

use AhmedEssam\MicroserviceInstaller\Commands\NewServiceCommand;
use AhmedEssam\MicroserviceInstaller\Commands\DoctorCommand;
use AhmedEssam\MicroserviceInstaller\Commands\UpdateCommand;
use AhmedEssam\MicroserviceInstaller\Commands\ListServicesCommand;
use AhmedEssam\MicroserviceInstaller\Commands\OpenServiceCommand;
use AhmedEssam\MicroserviceInstaller\Support\Filesystem;
use AhmedEssam\MicroserviceInstaller\Core\TemplateVersion;
use Symfony\Component\Console\Application;

/**
 * Main Microservice Installer Application (V2)
 * 
 * This class bootstraps and runs the Symfony Console application
 * with all available commands registered.
 */
final class MicroserviceInstaller
{
    public const VERSION = '2.0.0';
    private const NAME = 'Laravel Microservice Installer';

    private Application $application;

    public function __construct()
    {
        $this->application = new Application(self::NAME, self::VERSION);
        $this->registerCommands();
    }

    /**
     * Register all available commands
     */
    private function registerCommands(): void
    {
        $filesystem = new Filesystem();
        $templateVersion = new TemplateVersion($filesystem);

        // Core commands
        $this->application->add(new NewServiceCommand());
        $this->application->add(new DoctorCommand());
        $this->application->add(new UpdateCommand());
        $this->application->add(new ListServicesCommand($filesystem, $templateVersion));
        $this->application->add(new OpenServiceCommand($filesystem));

        // Show help by default when no command is specified
        // Users can use 'microservice list' to see services
    }

    /**
     * Run the application and return exit code
     */
    public function run(): int
    {
        return $this->application->run();
    }
}
