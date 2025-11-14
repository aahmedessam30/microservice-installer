# Changelog

All notable changes to `ahmedessam/microservice-installer` will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.0.0] - 2025-11-14

### Added

-   Initial release of Laravel Microservice Installer
-   PSR-4 compliant architecture with clean code structure
-   `microservice new` command to create new microservices
-   Interactive mode with wizard for service creation
-   Verbose mode with `-v` flag for detailed output
-   Dry-run mode with `--dry-run` to preview changes
-   Auto port detection with `--auto-port` flag
-   `microservice doctor` command for system diagnostics
-   `microservice list` command to view all services
-   `microservice open` command to open services in editor
-   `microservice update` command for self-update
-   User configuration file support (`~/.microservice-config`)
-   Automatic Docker configuration (compose, ports, volumes)
-   JWT RSA key pair generation
-   Service version tracking (`.service-version` file)
-   Template placeholder replacement
-   Environment file generation
-   Composer metadata updates
-   Colorful CLI output with tables and progress indicators
-   Windows compatibility with fallback mechanisms
-   Comprehensive documentation and examples

### Features

-   ✅ Creates microservices from template repository
-   ✅ Configures Docker Compose with unique ports
-   ✅ Generates JWT keys automatically
-   ✅ Updates all service-specific files
-   ✅ Validates service names
-   ✅ Detects available ports
-   ✅ Interactive prompts with validation
-   ✅ System health checks
-   ✅ Service status monitoring

[1.0.0]: https://github.com/aahmedessam30/microservice-installer/releases/tag/v1.0.0
