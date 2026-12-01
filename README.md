# NMS

NMS is a Laravel 13 application with an Inertia/React frontend, Mantine UI, and PostgreSQL as its primary database.

## Backend structure

The backend is organized as a module with explicit clean-architecture boundaries:

```text
app/Modules/Admin/
├── Application/     # Use cases, services, DTOs, and repository contracts
├── Domain/          # Domain entities, enums, and exceptions
├── Infrastructure/  # Persistence, providers, jobs, and logging adapters
└── Presentation/    # HTTP controllers, requests, middleware, and view models
```

Laravel routes remain under `routes/`, database code under `database/`, and automated tests under `tests/`.

## Local setup

Requirements: PHP 8.4+, Composer 2, Node.js 22+, npm, and a PostgreSQL server.

1. Copy `.env.example` to `.env`.
2. Set `DB_PASSWORD` to a strong local PostgreSQL password and configure the remaining `DB_*` values for your PostgreSQL server.
3. Install dependencies and initialize the application:

   ```sh
   composer install
   php artisan key:generate
   npm ci
   php artisan migrate
   ```

4. Run the application and Vite in separate terminals:

   ```sh
   php artisan serve
   npm run dev
   ```

Set `ADMIN_BOOTSTRAP_EMAIL` and `ADMIN_BOOTSTRAP_PASSWORD` in `.env` before running the user seeder. Do not commit `.env` or production credentials.

PostgreSQL is the only supported runtime database. SQLite remains available for isolated PHPUnit tests through `phpunit.xml`; MySQL and SQL Server connections are not configured.

Uploaded and processed images are stored under their collection directory followed by `YYYY/MM/DD`, using a 40-character random filename.

## Docker setup

Docker Compose starts the PHP-FPM application, Nginx, and PostgreSQL. The `.env` file must contain a non-empty `DB_PASSWORD`.

```sh
cp .env.example .env
php artisan key:generate
# Set DB_PASSWORD to a strong value in .env.
docker compose up -d --build
docker compose exec -T app php artisan migrate --force
```

The site is available at `http://localhost:8080` by default. PostgreSQL is exposed only on the local host at port `5432`; use `DB_PORT_HOST` to change that host port. Database migrations are deliberately run as a separate step, not automatically by every application container.

The existing SQLite database files are preserved and are not imported automatically. Back up existing data and plan an explicit data migration before using production data in PostgreSQL.

## GitHub workflows

- `ci.yml` runs PHP style checks, the currently supported test subset, a PostgreSQL migration check, and the frontend build.
- `security.yml` scans secrets and dependency vulnerabilities and runs CodeQL.
- `docker-publish.yml` publishes app and Nginx images to GHCR on the configured branches and version tags.
- `deploy.yml` requires the `production` environment secrets `DEPLOY_HOST`, `DEPLOY_USERNAME`, `DEPLOY_SSH_KEY`, `DEPLOY_PATH` (and optionally `DEPLOY_PORT`) plus the environment variable `APP_URL`. The deployment directory must contain its production `.env` and Compose configuration.

Some feature tests still depend on Blade views that have not yet been ported to React; the CI test command currently runs the unit suite and the feature tests that are supported by the migrated application.
