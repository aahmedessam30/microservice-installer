<?php

declare(strict_types=1);

namespace AhmedEssam\MicroserviceInstaller\Services;

use AhmedEssam\MicroserviceInstaller\Support\Filesystem;
use RuntimeException;
use Symfony\Component\Process\Process;

/**
 * Key Generator Service
 * 
 * Handles generating RSA key pairs for JWT authentication.
 * Creates keys/private.pem and keys/public.pem files.
 */
final class KeyGenerator
{
    private Filesystem $filesystem;

    public function __construct(Filesystem $filesystem)
    {
        $this->filesystem = $filesystem;
    }

    /**
     * Get OpenSSL config file path for Windows
     */
    private function getOpenSSLConfigPath(): ?string
    {
        // Common OpenSSL config locations on Windows
        $possiblePaths = [
            'C:\Program Files\Git\usr\ssl\openssl.cnf',
            'C:\Program Files\Git\mingw64\ssl\openssl.cnf',
            'C:\OpenSSL-Win64\bin\openssl.cfg',
            'C:\OpenSSL-Win32\bin\openssl.cfg',
            dirname(PHP_BINARY) . '\extras\ssl\openssl.cnf',
        ];

        foreach ($possiblePaths as $path) {
            if (file_exists($path)) {
                return $path;
            }
        }

        return null;
    }

    /**
     * Generate RSA key pair for JWT authentication
     * 
     * @throws RuntimeException
     */
    public function generate(string $servicePath): void
    {
        $keysDirectory = $servicePath . DIRECTORY_SEPARATOR . 'keys';

        // Create keys directory
        $this->filesystem->createDirectory($keysDirectory);

        // Try PHP OpenSSL first
        try {
            $this->generateWithPHPOpenSSL($keysDirectory);
        } catch (RuntimeException $e) {
            // Fallback to OpenSSL command line
            $this->generateWithOpenSSLCommand($keysDirectory);
        }

        // Ensure .gitignore includes keys directory
        $this->updateGitignore($servicePath);
    }

    /**
     * Generate keys using PHP OpenSSL extension
     * 
     * @throws RuntimeException
     */
    private function generateWithPHPOpenSSL(string $keysDirectory): void
    {
        // Configure OpenSSL with config file for Windows
        $config = [
            'private_key_bits' => 2048,
            'private_key_type' => OPENSSL_KEYTYPE_RSA,
        ];

        // Add config file path for Windows
        if (PHP_OS_FAMILY === 'Windows') {
            $configPath = $this->getOpenSSLConfigPath();
            if ($configPath !== null) {
                $config['config'] = $configPath;
            }
        }

        // Generate private key
        $privateKey = @openssl_pkey_new($config);

        if ($privateKey === false) {
            throw new RuntimeException('PHP OpenSSL failed to generate key');
        }

        // Export private key
        $privateKeyPem = '';
        $exportConfig = [];

        if (isset($config['config'])) {
            $exportConfig['config'] = $config['config'];
        }

        if (!@openssl_pkey_export($privateKey, $privateKeyPem, null, $exportConfig)) {
            throw new RuntimeException('Failed to export private key');
        }

        // Write private key
        $privateKeyPath = $keysDirectory . DIRECTORY_SEPARATOR . 'private.pem';
        $this->filesystem->write($privateKeyPath, $privateKeyPem);

        // Extract public key
        $publicKeyDetails = @openssl_pkey_get_details($privateKey);

        if ($publicKeyDetails === false || !isset($publicKeyDetails['key'])) {
            throw new RuntimeException('Failed to extract public key');
        }

        // Write public key
        $publicKeyPath = $keysDirectory . DIRECTORY_SEPARATOR . 'public.pem';
        $this->filesystem->write($publicKeyPath, $publicKeyDetails['key']);
    }

    /**
     * Generate keys using OpenSSL command line (fallback)
     * 
     * @throws RuntimeException
     */
    private function generateWithOpenSSLCommand(string $keysDirectory): void
    {
        $privateKeyPath = $keysDirectory . DIRECTORY_SEPARATOR . 'private.pem';
        $publicKeyPath = $keysDirectory . DIRECTORY_SEPARATOR . 'public.pem';

        // Generate private key
        $generatePrivate = new Process([
            'openssl',
            'genrsa',
            '-out',
            $privateKeyPath,
            '2048'
        ]);

        $generatePrivate->run();

        if (!$generatePrivate->isSuccessful()) {
            throw new RuntimeException('OpenSSL command failed: ' . $generatePrivate->getErrorOutput());
        }

        // Extract public key
        $generatePublic = new Process([
            'openssl',
            'rsa',
            '-in',
            $privateKeyPath,
            '-pubout',
            '-out',
            $publicKeyPath
        ]);

        $generatePublic->run();

        if (!$generatePublic->isSuccessful()) {
            throw new RuntimeException('Failed to extract public key: ' . $generatePublic->getErrorOutput());
        }
    }

    /**
     * Ensure keys directory is in .gitignore
     */
    private function updateGitignore(string $servicePath): void
    {
        $gitignorePath = $servicePath . DIRECTORY_SEPARATOR . '.gitignore';

        if (!$this->filesystem->exists($gitignorePath)) {
            return;
        }

        $content = $this->filesystem->read($gitignorePath);

        // Check if keys/ is already ignored
        if (str_contains($content, '/keys') || str_contains($content, 'keys/')) {
            return;
        }

        // Add keys directory to .gitignore
        $content .= PHP_EOL . '# JWT Keys' . PHP_EOL . '/keys' . PHP_EOL;
        $this->filesystem->write($gitignorePath, $content);
    }
}
