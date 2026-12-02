# Mohni Spa & Nails

Website for [Mohni Spa & Nails](https://mohnispanails.com), a spa and beauty salon in Winnipeg, Manitoba. The site presents the salon, services, contact information, promotions, and online booking, with a small admin area for managing homepage banners.

## Features

- Responsive public website
- Individual pages for spa, nail, skin, hair-removal, and beauty services
- Homepage banner management
- Admin authentication
- Square appointment-booking integration
- Interior-inspired ivory, charcoal, taupe, and eucalyptus color palette
- SQLite support for local development

## Technology

- PHP 7.3 or newer
- Laravel 8
- Blade templates
- SQLite for local development
- Laravel Mix, Sass, and JavaScript

## Local setup

Clone the repository and install the PHP and JavaScript dependencies:

```bash
git clone https://github.com/gags88/mohni-spa-nails.git
cd mohni-spa-nails
composer install
npm install
```

Create the local environment file and application key:

```bash
cp .env.example .env
php artisan key:generate
```

Create the SQLite database:

```bash
touch database/database.sqlite
```

Configure these values in `.env`, using the absolute path to your local database file:

```dotenv
DB_CONNECTION=sqlite
DB_DATABASE=/absolute/path/to/mohni-spa-nails/database/database.sqlite
DB_FOREIGN_KEYS=true
```

Run the migrations and build the frontend assets:

```bash
php artisan migrate
npm run development
```

Start the local development server:

```bash
php artisan serve
```

The website will be available at `http://127.0.0.1:8000`.

## Useful commands

```bash
# Run automated tests
php artisan test

# Check migration status
php artisan migrate:status

# Clear application caches
php artisan optimize:clear

# Build production assets
npm run production
```

## Square service price sync

The website price lists are the source for the guarded Square Catalog sync. Add a
Square access token with `ITEMS_READ` and `ITEMS_WRITE` permissions to your local
`.env` file. The token is ignored by Git and must never be committed.

```dotenv
SQUARE_ACCESS_TOKEN=your_private_token
SQUARE_ENVIRONMENT=production
SQUARE_LOCATION_ID=LDNGWM2MCEDEJ
SQUARE_CURRENCY=CAD
SQUARE_DEFAULT_SERVICE_DURATION_MINUTES=30
```

Validate the local price manifest, then run a read-only comparison:

```bash
php scripts/sync_square_services.php --validate
php scripts/sync_square_services.php --list-locations
php scripts/sync_square_services.php
```

After reviewing the report, apply uniquely matched changes:

```bash
php scripts/sync_square_services.php --apply
```

Missing or ambiguous services are skipped. If the report lists missing Square
categories, the script can create them during the apply step:

```bash
php scripts/sync_square_services.php --apply --create-categories
```

To build an empty Sandbox catalog from the website menus, use the Sandbox token
and Sandbox location ID, then run:

```bash
php scripts/sync_square_services.php --apply --create-categories --seed-sandbox
```

`--seed-sandbox` is hard-blocked in production. Services without a duration on
the website (including laser areas and complimentary add-ons) use the configured
default duration in Sandbox. Existing or ambiguous matches are never duplicated.

Labels such as `$85+` and `From $550` are not changed by default because Square
does not retain that website label in a fixed catalog price. Add
`--include-starting-prices` only when the numeric base price should be used.

## Square appointment integration

The custom appointment system uses the same server-side Square credentials and
keeps booking and payment features disabled until each integration phase is
verified. Production booking reads use separate credentials so Sandbox catalog
and payment testing can remain isolated. Configure the production booking values
in `.env`, then run the read-only foundation checks:

```dotenv
SQUARE_BOOKINGS_ENVIRONMENT=production
SQUARE_BOOKINGS_ACCESS_TOKEN=your_private_production_token
SQUARE_BOOKINGS_LOCATION_ID=LDNGWM2MCEDEJ
SQUARE_BOOKINGS_READ_ONLY=true
```

```bash
php artisan square:diagnose
```

The command verifies the configured location, appointment-service catalog,
business booking profile, and bookable team members. It never creates bookings,
customers, orders, or payments. Keep these feature flags disabled until the
customer-facing booking and payment steps are complete:

```dotenv
SQUARE_BOOKING_ENABLED=false
SQUARE_PAYMENT_ENABLED=false
```

## Project structure

- `app/Http/Controllers` — public and admin request handling
- `database/migrations` — database schema
- `public/css/interior-palette.css` — interior-inspired website palette
- `public/images` — production website imagery
- `resources/views` — Blade page templates and shared layouts
- `routes/web.php` — public, service, and admin routes

## Local files

The `.env` file, SQLite database, dependencies, runtime caches, and backup archives are intentionally excluded from Git. Never commit production credentials or customer data.

## Deployment

Pushes to `main` deploy the modern website to Hostinger through [the GitHub Actions workflow](.github/workflows/deploy.yml). The workflow detects whether Hostinger's document root points to the modern application and keeps the corresponding live or preview configuration. It runs the test suite, installs optimized Composer dependencies, runs migrations, and refreshes Laravel caches.

The runtime sync excludes unused legacy banners and frontend build sources, and keeps partial transfers so an interrupted first deployment can resume efficiently.

The live site is served at the domain root. The previous site is available at `/old/` using HTTP Basic authentication. Its pages and assets are served by the archive front controller, with the password hash stored outside the public document root. The deployment excludes the archive directory from synchronization and verifies that anonymous requests are rejected. The one-time cutover script retains the previous deployment configuration in a private server-side backup directory.

The GitHub repository requires a `HOSTINGER_SSH_KEY` Actions secret containing an unencrypted private key authorized for the Hostinger account. Production configuration remains in the server-side `.env` and is never copied from GitHub.

Frontend assets are committed in `public/css` and `public/js`; this legacy Laravel Mix project does not rebuild them during deployment.
