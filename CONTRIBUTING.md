# Contributing to Laravel Microservice Installer

Thank you for considering contributing to the Laravel Microservice Installer! We welcome contributions from the community.

## Code of Conduct

Please be respectful and constructive in your interactions with other contributors.

## How to Contribute

### Reporting Bugs

If you discover a bug, please create an issue on GitHub with:

-   A clear, descriptive title
-   Steps to reproduce the issue
-   Expected behavior
-   Actual behavior
-   Your environment (OS, PHP version, etc.)

### Suggesting Features

We welcome feature suggestions! Please:

-   Check if the feature has already been requested
-   Provide a clear description of the feature
-   Explain why it would be useful
-   Include examples if possible

### Pull Requests

1. **Fork the repository** and create your branch from `main`
2. **Follow PSR-12 coding standards**
3. **Write tests** for new features when applicable
4. **Update documentation** if you change functionality
5. **Keep PRs focused** - one feature/fix per PR
6. **Write clear commit messages**

### Development Setup

```bash
# Clone your fork
git clone https://github.com/your-username/microservice-installer.git
cd microservice-installer

# Install dependencies
composer install

# Test the installer locally
php bin/microservice doctor
php bin/microservice new test-service --dry-run
```

### Coding Standards

-   Follow **PSR-4** autoloading
-   Follow **PSR-12** coding style
-   Use **strict types**: `declare(strict_types=1);`
-   Keep classes **under 300 lines**
-   Use **type hints** for all parameters and return types
-   Write **meaningful variable names**
-   Add **PHPDoc comments** for public methods

### Testing

Before submitting a PR:

```bash
# Run PHPStan
vendor/bin/phpstan analyze

# Test commands manually
php bin/microservice doctor
php bin/microservice new test-service --dry-run
php bin/microservice list
```

### Commit Messages

Use clear, descriptive commit messages:

```
Add: New feature description
Fix: Bug fix description
Update: Changes to existing feature
Refactor: Code improvements without functional changes
Docs: Documentation updates
```

## Questions?

Feel free to open an issue for any questions or clarifications.

Thank you for contributing! 🚀
