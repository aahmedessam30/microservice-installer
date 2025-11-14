# Laravel Microservice Template Analysis

**Repository:** `aahmedessam30/laravel-microservice-template`  
**Analysis Date:** November 14, 2025  
**Template Version:** Laravel 12, PHP 8.3

---

## Table of Contents

1. [Executive Summary](#executive-summary)
2. [Folder Structure Analysis](#folder-structure-analysis)
3. [Template Placeholders](#template-placeholders)
4. [Docker Configuration](#docker-configuration)
5. [Feature Modules](#feature-modules)
6. [Installer Requirements](#installer-requirements)
7. [Service Isolation Strategy](#service-isolation-strategy)
8. [Implementation Roadmap](#implementation-roadmap)

---

## Executive Summary

The `laravel-microservice-template` is a production-ready template for creating isolated Laravel-based microservices following Clean Architecture principles. Each service instance cloned from this template operates independently with its own database, Redis prefix, Docker containers, and port mapping.

**Key Characteristics:**

- **Architecture:** Clean Architecture with Action/DTO/Service/Repository layers
- **Tech Stack:** Laravel 12, PHP 8.3, Docker, MySQL, Redis, Nginx
- **API Standards:** OpenAPI 3.1, Swagger UI, API versioning
- **Code Quality:** PHPStan Level 6, Laravel Pint (PSR-12), Pest/PHPUnit
- **Service Communication:** JWT-based authentication, HTTP clients, event bus

---

## Folder Structure Analysis

### Root Level Files

| File                 | Purpose                            | Modify per Service                     |
| -------------------- | ---------------------------------- | -------------------------------------- |
| `composer.json`      | PHP dependencies, project metadata | ✅ Yes (name, description)             |
| `.env.example`       | Environment configuration template | ✅ Yes (service-specific values)       |
| `docker-compose.yml` | Container orchestration            | ✅ Yes (ports, service names, volumes) |
| `Makefile`           | Build automation commands          | ❌ No (generic commands)               |
| `README.md`          | Project documentation              | ✅ Yes (service-specific docs)         |
| `phpstan.neon`       | Static analysis config             | ❌ No (shared standards)               |
| `pint.json`          | Code style config                  | ❌ No (shared standards)               |

### app/ Directory

```
app/
├── Actions/              # Business logic actions (Action pattern)
│   └── Contracts/        # Action interfaces
├── Console/
│   └── Commands/         # Artisan commands
├── Data/
│   └── DTOs/            # Data Transfer Objects (immutable)
├── Events/              # Domain events
│   └── Contracts/       # Event interfaces
├── Exceptions/          # Custom exceptions
│   └── ApiExceptionHandler.php
├── Http/
│   ├── Controllers/
│   │   └── Api/
│   │       ├── HealthController.php      # Health checks
│   │       └── VersionController.php     # Version info
│   ├── Middleware/
│   │   ├── CorrelationIdMiddleware.php  # Request tracking
│   │   └── JwtAuthMiddleware.php        # JWT verification
│   ├── Requests/        # Form request validation
│   └── Resources/       # API resource transformers
├── Models/              # Eloquent models
├── Providers/
│   └── AppServiceProvider.php           # Service bindings
├── Repositories/        # Data access layer
│   └── Contracts/       # Repository interfaces
└── Services/            # Business services
    ├── Contracts/       # Service interfaces
    └── OpenApiService.php               # OpenAPI spec handling
```

**Key Characteristics:**

- **Strict separation of concerns** through dedicated folders
- **Contract-based design** for all major components (Actions, Services, Repositories, Events)
- **Immutable DTOs** for data transfer between layers
- **Middleware** for cross-cutting concerns (correlation ID, JWT auth)

### bootstrap/ Directory

```
bootstrap/
├── app.php              # Application bootstrap (Laravel 12 pattern)
└── cache/               # Bootstrap cache files
```

**Notable:** Laravel 12 uses streamlined `app.php` with middleware and exception handler configuration.

### config/ Directory

```
config/
├── app.php              # Application config
├── cache.php            # Cache stores (Redis with prefix)
├── database.php         # Database connections
├── jwt.php              # JWT verification settings
├── logging.php          # Logging channels
├── queue.php            # Queue connections
├── service.php          # Service identity (name, version)
└── ...
```

**Service-Specific Configs:**

- `config/service.php` - Service name and version
- `config/database.php` - Database credentials per service
- `config/cache.php` - Redis prefix for isolation
- `config/jwt.php` - Public key path (can be shared or per-service)

### database/ Directory

```
database/
├── factories/           # Model factories for testing
├── migrations/          # Database migrations
└── seeders/            # Data seeders
```

**Isolation Strategy:** Each service has its own database schema, managed independently.

### docker/ Directory

```
docker/
├── Dockerfile           # Multi-stage PHP-FPM build
├── nginx/
│   └── default.conf    # Nginx configuration
└── php/
    └── php.ini         # PHP runtime configuration
```

**Dockerfile Stages:**

1. **base:** Common PHP extensions (pdo_mysql, redis, opcache)
2. **production:** Optimized build (composer --no-dev, Laravel caching)
3. **development:** Xdebug included

### docs/ Directory

```
docs/
├── architecture.md              # Clean Architecture overview
├── folder-structure.md          # Detailed structure docs
├── how-to-create-new-service.md # Service setup guide
└── openapi/
    └── api-v1.yaml             # OpenAPI 3.1 specification
```

**Documentation Strategy:** Each service maintains its own OpenAPI spec with service-specific endpoints.

### routes/ Directory

```
routes/
├── api.php              # API routes (versioned: /api/v1/, /api/v2/)
├── console.php          # Artisan commands
└── web.php             # Web routes (Swagger UI)
```

**Key Endpoints:**

- `GET /api/health` - Health check (database, cache, queue)
- `GET /api/version` - Service version information
- `GET /api/docs` - Swagger UI for OpenAPI specs

### storage/ Directory

```
storage/
├── app/
├── framework/
│   ├── cache/
│   ├── sessions/
│   └── views/
└── logs/
```

**Volume Mounting:** Each service has isolated storage volumes in Docker.

### tests/ Directory

```
tests/
├── Feature/             # Feature tests (HTTP, database)
├── Unit/               # Unit tests (isolated logic)
└── Pest.php            # Pest configuration
```

**Testing Tools:** Pest (preferred) and PHPUnit support.

---

## Template Placeholders

### 1. Service Identity

**In `config/service.php`:**

```php
'service_name' => env('SERVICE_NAME', 'laravel-microservice'),
'service_version' => env('SERVICE_VERSION', '1.0.0'),
```

**In `.env`:**

```env
SERVICE_NAME=laravel-microservice
SERVICE_VERSION=1.0.0
```

**Usage:**

- Health endpoint response
- Version endpoint response
- OpenAPI spec metadata
- Logging context
- Distributed tracing

**Installer Action:** Replace with actual service name (e.g., `user-service`, `payment-service`)

---

### 2. Application Configuration

**In `.env`:**

```env
APP_NAME=Laravel
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8000
APP_PORT=8000
```

**Installer Action:**

- Set `APP_NAME` to service name
- Generate `APP_KEY` via `php artisan key:generate`
- Set unique `APP_PORT` (8000, 8001, 8002, etc.)
- Update `APP_URL` with correct port

---

### 3. Database Configuration

**In `.env`:**

```env
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=laravel_microservice
DB_USERNAME=root
DB_PASSWORD=secret
```

**Installer Action:**

- Set `DB_DATABASE` to service-specific name (e.g., `user_service_db`)
- Optionally set unique `DB_USERNAME` and `DB_PASSWORD` per service
- Update `DB_HOST` if using external database

---

### 4. Cache Configuration

**In `.env`:**

```env
CACHE_STORE=redis
CACHE_PREFIX=laravel_microservice_cache
```

**In `config/cache.php`:**

```php
'prefix' => env('CACHE_PREFIX', Str::slug(env('APP_NAME', 'laravel'), '_').'_cache'),
```

**Installer Action:**

- Set `CACHE_PREFIX` to unique value per service (e.g., `user_service_cache`)
- Prevents cache key collisions between services

---

### 5. Queue Configuration

**In `.env`:**

```env
QUEUE_CONNECTION=redis
REDIS_HOST=redis
REDIS_PASSWORD=null
REDIS_PORT=6379
```

**Installer Action:**

- Use shared Redis with unique prefix (via `CACHE_PREFIX`)
- Alternatively, use separate Redis instances per service

---

### 6. JWT Configuration

**In `.env`:**

```env
JWT_PUBLIC_KEY_PATH=keys/public.pem
JWT_ALGORITHM=RS256
JWT_LEEWAY=60
```

**Installer Action:**

- Copy shared public key to `keys/public.pem` OR
- Generate service-specific key pair

---

### 7. Docker Compose Services

**In `docker-compose.yml`:**

```yaml
services:
  php-fpm:
    container_name: laravel-microservice-php
    # ...

  nginx:
    container_name: laravel-microservice-nginx
    ports:
      - "8000:80"

  mysql:
    container_name: laravel-microservice-mysql
    environment:
      MYSQL_DATABASE: laravel_microservice
      MYSQL_ROOT_PASSWORD: secret

  redis:
    container_name: laravel-microservice-redis
```

**Installer Action:**

- Replace all `laravel-microservice` with actual service name
- Set unique external ports (8000→8001, 8002, etc.)
- Update volume names for isolation

---

### 8. Composer Package

**In `composer.json`:**

```json
{
  "name": "your-org/laravel-microservice-template",
  "description": "Laravel microservice template",
  "type": "project"
}
```

**Installer Action:**

- Update `name` to match service (e.g., `your-org/user-service`)
- Update `description` with service purpose

---

## Docker Configuration

### Dockerfile Structure

**Location:** `docker/Dockerfile`

**Multi-Stage Build:**

```dockerfile
# Stage 1: Base - Common dependencies
FROM php:8.3-fpm-alpine AS base
# Install: pdo_mysql, redis, opcache, zip, intl

# Stage 2: Production - Optimized build
FROM base AS production
COPY . /var/www/html
RUN composer install --no-dev --optimize-autoloader
RUN php artisan config:cache && php artisan route:cache && php artisan view:cache

# Stage 3: Development - Debug tools
FROM base AS development
RUN pecl install xdebug && docker-php-ext-enable xdebug
```

**Key Features:**

- **Alpine Linux** for minimal image size
- **Production caching** for Laravel config/routes/views
- **Xdebug** available in development stage
- **Non-root user** for security

---

### Docker Compose Architecture

**Inferred Structure:**

```yaml
version: "3.8"

services:
  php-fpm:
    build:
      context: .
      dockerfile: docker/Dockerfile
      target: development
    container_name: ${SERVICE_NAME}-php
    volumes:
      - .:/var/www/html
    networks:
      - microservice-network
    depends_on:
      - mysql
      - redis

  nginx:
    image: nginx:alpine
    container_name: ${SERVICE_NAME}-nginx
    ports:
      - "${APP_PORT}:80"
    volumes:
      - .:/var/www/html
      - ./docker/nginx/default.conf:/etc/nginx/conf.d/default.conf
    networks:
      - microservice-network
    depends_on:
      - php-fpm

  mysql:
    image: mysql:8.0
    container_name: ${SERVICE_NAME}-mysql
    environment:
      MYSQL_DATABASE: ${DB_DATABASE}
      MYSQL_ROOT_PASSWORD: ${DB_PASSWORD}
    volumes:
      - mysql-data:/var/lib/mysql
    networks:
      - microservice-network

  redis:
    image: redis:alpine
    container_name: ${SERVICE_NAME}-redis
    networks:
      - microservice-network

volumes:
  mysql-data:

networks:
  microservice-network:
    driver: bridge
```

**Isolation Strategy:**

- Each service has unique container names
- Unique external ports (APP_PORT)
- Isolated volumes per service
- Shared network for inter-service communication (optional)

---

## Feature Modules

### 1. Health Check System

**Files:**

- `app/Http/Controllers/Api/HealthController.php`
- Route: `GET /api/health`

**Checks:**

- Database connection
- Cache connection (Redis)
- Queue connection (Redis)
- Service metadata (name, version)

**Response Example:**

```json
{
  "status": "healthy",
  "service": "user-service",
  "checks": {
    "database": "ok",
    "cache": "ok",
    "queue": "ok"
  },
  "timestamp": "2025-11-14T12:00:00Z"
}
```

---

### 2. Version Information

**Files:**

- `app/Http/Controllers/Api/VersionController.php`
- Route: `GET /api/version`

**Response Example:**

```json
{
  "service_name": "user-service",
  "service_version": "1.0.0",
  "php_version": "8.3.0",
  "laravel_version": "12.0.0",
  "environment": "production"
}
```

---

### 3. OpenAPI Documentation

**Files:**

- `app/Services/OpenApiService.php`
- `docs/openapi/api-v1.yaml`
- Route: `GET /api/docs` (Swagger UI)

**Features:**

- Dynamic service metadata injection
- Server URL replacement based on APP_URL
- Swagger UI for interactive API testing
- OpenAPI 3.1 specification

---

### 4. JWT Authentication

**Files:**

- `app/Http/Middleware/JwtAuthMiddleware.php`
- `config/jwt.php`

**Features:**

- RSA public key verification (RS256)
- Token leeway (60 seconds)
- Protected route support
- User context extraction

---

### 5. Correlation ID Tracking

**Files:**

- `app/Http/Middleware/CorrelationIdMiddleware.php`

**Features:**

- Unique request ID generation
- Header injection: `X-Correlation-ID`
- Distributed tracing support
- Logging context enrichment

---

### 6. Action Pattern

**Structure:**

```
app/Actions/
├── Contracts/
│   └── ActionContract.php
└── ExampleAction.php
```

**Purpose:**

- Single-responsibility business logic
- Testable, reusable actions
- Dependency injection via contracts

---

### 7. Data Transfer Objects (DTOs)

**Structure:**

```
app/Data/DTOs/
└── ExampleDTO.php
```

**Characteristics:**

- Immutable data containers
- Type-safe data transfer
- Validation at boundaries

---

### 8. Repository Pattern

**Structure:**

```
app/Repositories/
├── Contracts/
│   └── RepositoryContract.php
└── ExampleRepository.php
```

**Purpose:**

- Data access abstraction
- Testable via interfaces
- Swappable implementations

---

### 9. Domain Events

**Structure:**

```
app/Events/
├── Contracts/
│   └── EventContract.php
└── ExampleEvent.php
```

**Purpose:**

- Event-driven architecture
- Inter-service communication
- Decoupled event handling

---

### 10. API Exception Handling

**Files:**

- `app/Exceptions/ApiExceptionHandler.php`
- Registered in `bootstrap/app.php`

**Features:**

- Consistent JSON error responses
- HTTP status code mapping
- Validation error formatting

---

### 11. API Versioning

**Implementation:**

```php
// routes/api.php
Route::prefix('v1')->group(function () {
    Route::get('/users', [UserController::class, 'index']);
});

Route::prefix('v2')->group(function () {
    Route::get('/users', [UserV2Controller::class, 'index']);
});
```

**URL Pattern:** `/api/v1/`, `/api/v2/`

---

### 12. Code Quality Tools

**PHPStan (Level 6):**

```bash
make analyse
# or
./vendor/bin/phpstan analyse
```

**Laravel Pint (PSR-12):**

```bash
make format
# or
./vendor/bin/pint
```

---

### 13. Testing Framework

**Pest Configuration:**

```bash
make test
# or
./vendor/bin/pest
```

**Test Types:**

- Feature tests (HTTP, database)
- Unit tests (isolated logic)

---

## Installer Requirements

### Files to Modify per Service

| File                       | Modifications                                                       |
| -------------------------- | ------------------------------------------------------------------- |
| `.env`                     | All service-specific variables (name, port, database, cache prefix) |
| `composer.json`            | Package name, description                                           |
| `docker-compose.yml`       | Container names, ports, environment variables, volume names         |
| `README.md`                | Service-specific documentation                                      |
| `config/service.php`       | Default service name/version                                        |
| `docs/openapi/api-v1.yaml` | Service metadata (title, description, servers)                      |

---

### Files to Create per Service

| File              | Source             | Purpose                    |
| ----------------- | ------------------ | -------------------------- |
| `.env`            | `.env.example`     | Runtime configuration      |
| `keys/public.pem` | External/Generated | JWT verification key       |
| `.env.testing`    | Custom             | Testing environment config |

---

### Commands to Run per Service

```bash
# 1. Clone template
git clone https://github.com/aahmedessam30/laravel-microservice-template.git service-name

# 2. Install dependencies
composer install

# 3. Generate application key
php artisan key:generate

# 4. Create keys directory
mkdir -p keys

# 5. Copy JWT public key (if shared)
cp /path/to/shared/public.pem keys/public.pem

# 6. Build and start containers
docker-compose build
docker-compose up -d

# 7. Run migrations
docker-compose exec php-fpm php artisan migrate

# 8. Verify health
curl http://localhost:8000/api/health

# 9. Access Swagger UI
open http://localhost:8000/api/docs
```

---

### Files That Remain Unchanged

- `app/` directory structure (Actions, DTOs, Services, Repositories patterns)
- `bootstrap/app.php` (application bootstrap)
- `config/` files (except service.php)
- `docker/Dockerfile` (multi-stage build)
- `docker/nginx/default.conf` (Nginx config)
- `docker/php/php.ini` (PHP config)
- `Makefile` (build commands)
- `phpstan.neon` (static analysis config)
- `pint.json` (code style config)
- `tests/Pest.php` (test configuration)

---

## Service Isolation Strategy

### 1. Database Isolation

**Strategy:** Each service has its own database schema.

```env
# user-service
DB_DATABASE=user_service_db

# payment-service
DB_DATABASE=payment_service_db

# order-service
DB_DATABASE=order_service_db
```

**Benefits:**

- Independent migrations
- No schema coupling
- Isolated data access
- Service-specific backups

---

### 2. Cache Isolation

**Strategy:** Use unique Redis prefixes per service.

```env
# user-service
CACHE_PREFIX=user_service_cache

# payment-service
CACHE_PREFIX=payment_service_cache
```

**Alternative:** Separate Redis instances per service.

**Benefits:**

- No cache key collisions
- Independent cache clearing
- Service-specific TTLs

---

### 3. Port Isolation

**Strategy:** Assign unique external ports per service.

```yaml
# user-service (docker-compose.yml)
nginx:
  ports:
    - "8000:80"

# payment-service (docker-compose.yml)
nginx:
  ports:
    - "8001:80"

# order-service (docker-compose.yml)
nginx:
  ports:
    - "8002:80"
```

**Port Allocation:**

- 8000: User Service
- 8001: Payment Service
- 8002: Order Service
- 8003: Notification Service
- etc.

---

### 4. Container Isolation

**Strategy:** Unique container names per service.

```yaml
# user-service
services:
  php-fpm:
    container_name: user-service-php
  nginx:
    container_name: user-service-nginx
  mysql:
    container_name: user-service-mysql
  redis:
    container_name: user-service-redis

# payment-service
services:
  php-fpm:
    container_name: payment-service-php
  nginx:
    container_name: payment-service-nginx
  mysql:
    container_name: payment-service-mysql
  redis:
    container_name: payment-service-redis
```

---

### 5. Volume Isolation

**Strategy:** Unique volume names per service.

```yaml
# user-service
volumes:
  user-service-mysql-data:

# payment-service
volumes:
  payment-service-mysql-data:
```

---

### 6. Network Strategy

**Option A: Shared Network (Inter-service Communication)**

```yaml
networks:
  microservices-network:
    external: true
```

**Option B: Isolated Networks (No Direct Communication)**

```yaml
networks:
  user-service-network:
    driver: bridge
```

**Recommendation:** Use shared network with service discovery for microservice communication.

---

## Implementation Roadmap

### Phase 1: Installer Core Logic

**Tasks:**

1. Build CLI interface for installer (prompts for service name, port, database config)
2. Clone template repository to target directory
3. Implement string replacement engine for placeholders
4. Generate `.env` file from `.env.example` with customizations
5. Modify `docker-compose.yml` with service-specific values
6. Update `composer.json` metadata
7. Update `README.md` with service name

**Deliverable:** Functional installer that creates customized service directories

---

### Phase 2: Validation Module

**Tasks:**

1. Port availability checker (prevent conflicts)
2. Service name validator (no duplicates, valid format)
3. Database connection tester (verify credentials before migration)
4. Redis connection tester
5. Docker daemon checker (ensure Docker is running)

**Deliverable:** Pre-installation validation that prevents common errors

---

### Phase 3: Initialization Module

**Tasks:**

1. Execute: `composer install`
2. Generate: `php artisan key:generate`
3. Create: `keys/` directory
4. Copy: JWT public key (if shared)
5. Build: `docker-compose build`
6. Start: `docker-compose up -d`
7. Migrate: `docker-compose exec php-fpm php artisan migrate`
8. Verify: Health endpoint returns 200 OK

**Deliverable:** Fully initialized and running service instance

---

### Phase 4: Service Management

**Tasks:**

1. List all installed services
2. Start/stop/restart service containers
3. View service logs
4. Run artisan commands in service context
5. Update service configuration
6. Remove service (with confirmation)

**Deliverable:** Service lifecycle management CLI

---

### Phase 5: Advanced Features

**Tasks:**

1. Service discovery registration (Consul/etcd)
2. API gateway configuration (Kong/Traefik)
3. Monitoring integration (Prometheus metrics)
4. Logging aggregation (ELK stack)
5. CI/CD pipeline generation (GitHub Actions/GitLab CI)
6. Kubernetes manifest generation

**Deliverable:** Production-ready microservice infrastructure

---

## Conclusion

The Laravel Microservice Template provides a robust foundation for building isolated, scalable microservices. The installer should:

1. **Automate** the cloning and customization process
2. **Validate** configuration before installation
3. **Initialize** services with proper dependencies
4. **Isolate** services using unique ports, databases, and containers
5. **Standardize** service structure and patterns

**Key Success Factors:**

- ✅ Clear separation between template and service-specific values
- ✅ Consistent folder structure across all services
- ✅ Robust health checks and monitoring endpoints
- ✅ Comprehensive documentation and OpenAPI specs
- ✅ Production-ready Docker configuration
- ✅ Code quality enforcement (PHPStan, Pint, Pest)

**Next Steps:**
Begin Phase 1 implementation with CLI interface and core cloning logic.
