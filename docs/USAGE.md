# Laravel Microservice Installer - Usage Guide

## Quick Start

### 1. Install the Installer

```bash
# Global installation (recommended)
composer global require aahmedessam/microservice-installer

# Or local installation
composer require aahmedessam/microservice-installer --dev
```

### 2. Create Your First Microservice

```bash
# Create a new microservice
microservice new auth-service --port=8000

# Navigate to the service
cd auth-service

# Install dependencies
composer install

# Generate application key
php artisan key:generate

# Start Docker containers
docker-compose up -d

# Run migrations
docker-compose exec app php artisan migrate

# Test the service
curl http://localhost:8000/api/health
```

## Command Reference

### `microservice new <service-name> [--port=8100]`

Creates a new Laravel microservice from the template.

**Arguments:**

- `service-name` (required): Name of the microservice (lowercase, hyphens allowed)

**Options:**

- `--port, -p`: Port number for the service (default: 8100, range: 1024-65535)

**Examples:**

```bash
# Basic usage with default port (8100)
microservice new user-service

# Specify custom port
microservice new payment-service --port=8001

# Short option syntax
microservice new order-service -p 8002

# Multiple services with incremental ports
microservice new auth-service --port=8000
microservice new user-service --port=8001
microservice new payment-service --port=8002
microservice new order-service --port=8003
microservice new notification-service --port=8004
```

## Service Naming Best Practices

### Valid Service Names

✅ **Good examples:**

```
auth-service
user-management
payment-gateway
order-processing
notification-service
inventory-system
```

### Naming Rules

- **Lowercase only**: `user-service` ✅ not `User-Service` ❌
- **Hyphens allowed**: `payment-gateway` ✅
- **Underscores not allowed**: `user_service` ❌
- **No spaces**: `user service` ❌
- **Cannot start/end with hyphen**: `-auth-service-` ❌

### Recommended Naming Convention

Follow domain-driven design principles:

```
<domain>-service
<bounded-context>-service
<aggregate>-management
<capability>-gateway
```

## Port Management Strategy

### Development Environment

Use sequential ports starting from 8000:

| Service              | Port | Purpose                        |
| -------------------- | ---- | ------------------------------ |
| auth-service         | 8000 | Authentication & Authorization |
| user-service         | 8001 | User Management                |
| payment-service      | 8002 | Payment Processing             |
| order-service        | 8003 | Order Management               |
| notification-service | 8004 | Notifications (Email, SMS)     |
| inventory-service    | 8005 | Inventory Management           |
| shipping-service     | 8006 | Shipping & Logistics           |
| analytics-service    | 8007 | Analytics & Reporting          |

### Production Environment

Use standard ports with reverse proxy (Nginx/Traefik):

```
External: https://auth.yourdomain.com → Internal: localhost:8000
External: https://users.yourdomain.com → Internal: localhost:8001
External: https://payments.yourdomain.com → Internal: localhost:8002
```

## Post-Installation Checklist

After creating a service, follow these steps:

### 1. Install Dependencies

```bash
cd service-name
composer install
```

### 2. Generate Application Key

```bash
php artisan key:generate
```

### 3. Generate JWT Keys (if needed)

If JWT key generation failed during installation:

```bash
mkdir -p keys
openssl genrsa -out keys/private.pem 2048
openssl rsa -in keys/private.pem -pubout -out keys/public.pem
```

### 4. Configure Environment

Edit `.env` file if needed:

```env
# Review and update if necessary
DB_DATABASE=your_service_db
DB_USERNAME=root
DB_PASSWORD=secret

# Verify port configuration
APP_PORT=8000
APP_URL=http://localhost:8000
```

### 5. Start Docker Containers

```bash
# Start all containers
docker-compose up -d

# View logs
docker-compose logs -f

# Check container status
docker-compose ps
```

### 6. Run Database Migrations

```bash
# Run migrations
docker-compose exec app php artisan migrate

# Or with seeding
docker-compose exec app php artisan migrate --seed
```

### 7. Verify Service Health

```bash
# Health check endpoint
curl http://localhost:8000/api/health

# Expected response:
{
  "status": "healthy",
  "service": "your-service",
  "checks": {
    "database": "ok",
    "cache": "ok",
    "queue": "ok"
  },
  "timestamp": "2025-11-14T12:00:00Z"
}

# Version endpoint
curl http://localhost:8000/api/version

# API documentation
open http://localhost:8000/api/docs
```

## Common Use Cases

### Creating a Complete Microservices Architecture

```bash
# Create core services
microservice new auth-service --port=8000
microservice new user-service --port=8001
microservice new payment-service --port=8002

# Create domain services
microservice new order-service --port=8003
microservice new inventory-service --port=8004
microservice new shipping-service --port=8005

# Create support services
microservice new notification-service --port=8006
microservice new analytics-service --port=8007
microservice new logging-service --port=8008
```

### Development Workflow

```bash
# 1. Create service
microservice new feature-service --port=8010

cd feature-service

# 2. Setup
composer install
php artisan key:generate

# 3. Start containers
docker-compose up -d

# 4. Setup database
docker-compose exec app php artisan migrate

# 5. Run tests
docker-compose exec app php artisan test

# 6. Code quality
docker-compose exec app ./vendor/bin/pint
docker-compose exec app ./vendor/bin/phpstan analyse

# 7. Stop when done
docker-compose down
```

### Team Collaboration

Each team member can create their own service instances:

```bash
# Developer 1
microservice new user-service --port=8001

# Developer 2
microservice new order-service --port=8002

# Both can work independently without conflicts
```

## Docker Commands

### Container Management

```bash
# Start all services
docker-compose up -d

# Stop all services
docker-compose down

# Restart services
docker-compose restart

# View logs
docker-compose logs -f app
docker-compose logs -f nginx
docker-compose logs -f mysql

# Execute commands in container
docker-compose exec app php artisan migrate
docker-compose exec app php artisan test
docker-compose exec app composer install
```

### Database Management

```bash
# Access MySQL shell
docker-compose exec mysql mysql -u root -psecret

# Import database
docker-compose exec mysql mysql -u root -psecret db_name < backup.sql

# Export database
docker-compose exec mysql mysqldump -u root -psecret db_name > backup.sql

# Reset database
docker-compose exec app php artisan migrate:fresh --seed
```

## Troubleshooting

### "Directory already exists"

**Problem:** Service directory already exists

**Solution:**

```bash
# Remove existing directory
rm -rf service-name

# Or choose a different name
microservice new service-name-v2
```

### "Failed to clone template repository"

**Problem:** Git or network issues

**Solution:** The installer automatically falls back to ZIP download. Ensure:

- Internet connection is active
- GitHub is accessible
- No firewall blocking downloads

### "Could not generate JWT keys"

**Problem:** OpenSSL configuration issue

**Solution:** Generate keys manually:

```bash
cd service-name
mkdir -p keys
openssl genrsa -out keys/private.pem 2048
openssl rsa -in keys/private.pem -pubout -out keys/public.pem
chmod 600 keys/private.pem
```

### "Port already in use"

**Problem:** Another service is using the port

**Solution:**

```bash
# Find what's using the port (Linux/Mac)
lsof -i :8000

# Find what's using the port (Windows)
netstat -ano | findstr :8000

# Use a different port
microservice new service-name --port=8010
```

### Docker Container Won't Start

**Problem:** Docker compose errors

**Solution:**

```bash
# Check logs
docker-compose logs

# Rebuild containers
docker-compose down
docker-compose build --no-cache
docker-compose up -d

# Check Docker is running
docker ps
```

## Advanced Configuration

### Custom Template Repository

If you want to use a forked template:

Edit `src/Services/TemplateCloner.php`:

```php
private const TEMPLATE_REPO = 'https://github.com/your-username/your-template.git';
private const TEMPLATE_ZIP = 'https://github.com/your-username/your-template/archive/refs/heads/main.zip';
```

### Environment-Specific Configuration

Create environment-specific env files:

```bash
# Development
cp .env .env.development

# Staging
cp .env .env.staging

# Production
cp .env .env.production
```

Use with Docker:

```bash
docker-compose --env-file .env.production up -d
```

## Next Steps

1. **Learn the Architecture**: Read `TEMPLATE_ANALYSIS.md` for detailed template structure
2. **Customize Services**: Add your business logic to the service
3. **Setup CI/CD**: Configure GitHub Actions or GitLab CI
4. **Deploy**: Use Docker Swarm or Kubernetes for orchestration
5. **Monitor**: Integrate with Prometheus, Grafana, or ELK stack

## Support & Resources

- **Template Repository**: [laravel-microservice-template](https://github.com/aahmedessam30/laravel-microservice-template)
- **Installer Repository**: [microservice-installer](https://github.com/aahmedessam30/microservice-installer)
- **Documentation**: See `TEMPLATE_ANALYSIS.md` for architecture details
- **Issues**: Report bugs on GitHub Issues
- **Email**: aahmedessam30@gmail.com

---

**Happy Microservice Development! 🚀**
