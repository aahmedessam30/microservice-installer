<?php

declare(strict_types=1);

namespace AhmedEssam\MicroserviceInstaller\Services;

use AhmedEssam\MicroserviceInstaller\Data\NewServiceOptionsDTO;

/**
 * Summary Builder
 * 
 * Builds a comprehensive preview summary for dry-run mode.
 */
final class SummaryBuilder
{
    /**
     * Build summary for dry-run mode
     */
    public function build(NewServiceOptionsDTO $options, string $templateUrl): string
    {
        $summary = [];

        $summary[] = '┌─────────────────────────────────────────────────────────┐';
        $summary[] = '│            DRY RUN - NO FILES WILL BE CREATED           │';
        $summary[] = '└─────────────────────────────────────────────────────────┘';
        $summary[] = '';
        $summary[] = 'Service Configuration:';
        $summary[] = '  • Service Name     : ' . $options->getServiceName();
        $summary[] = '  • Port             : ' . $options->getPort();
        $summary[] = '  • Template         : ' . $templateUrl;
        $summary[] = '  • Generate JWT Keys: ' . ($options->shouldGenerateKeys() ? 'Yes' : 'No');
        $summary[] = '';
        $summary[] = 'Operations to be performed:';
        $summary[] = '  1. Clone template from GitHub';
        $summary[] = '  2. Replace service name in templates';
        $summary[] = '  3. Configure Docker Compose (ports, volumes, containers)';
        $summary[] = '  4. Generate .env file';
        $summary[] = '  5. Update composer.json';

        if ($options->shouldGenerateKeys()) {
            $summary[] = '  6. Generate JWT RSA key pair';
            $summary[] = '  7. Create service configuration';
        } else {
            $summary[] = '  6. Create service configuration';
        }

        $summary[] = '';
        $summary[] = 'Files to be created/modified:';
        $summary[] = '  • .env';
        $summary[] = '  • docker-compose.yml';
        $summary[] = '  • composer.json';
        $summary[] = '  • README.md';
        $summary[] = '  • config/service.php';

        if ($options->shouldGenerateKeys()) {
            $summary[] = '  • keys/private.pem';
            $summary[] = '  • keys/public.pem';
            $summary[] = '  • .gitignore (updated)';
        }

        $summary[] = '';
        $summary[] = 'Docker Configuration:';
        $summary[] = '  • Container Names  : ' . $options->getServiceName() . '-app, ' .
            $options->getServiceName() . '-nginx, ' .
            $options->getServiceName() . '-mysql';
        $summary[] = '  • Port Mapping     : ${APP_PORT}:80';
        $summary[] = '  • Volume Names     : ' . $options->getServiceName() . '-data';
        $summary[] = '';
        $summary[] = 'Environment Variables:';
        $summary[] = '  • SERVICE_NAME     : ' . $options->getServiceName();
        $summary[] = '  • APP_NAME         : ' . ucwords(str_replace('-', ' ', $options->getServiceName()));
        $summary[] = '  • APP_PORT         : ' . $options->getPort();
        $summary[] = '  • APP_URL          : http://localhost:' . $options->getPort();
        $summary[] = '  • DB_DATABASE      : ' . str_replace('-', '_', $options->getServiceName()) . '_db';
        $summary[] = '  • CACHE_PREFIX     : ' . str_replace('-', '_', $options->getServiceName()) . '_cache';
        $summary[] = '';

        return implode(PHP_EOL, $summary);
    }
}
