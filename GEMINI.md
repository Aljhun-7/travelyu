# Project Overview

This is a Laravel 12 web application named "TravElyu". Based on the file structure and model names, it appears to be a travel and booking platform. The application allows users to browse a catalog of travel spots, book packages, and manage their profiles. It also includes an admin dashboard for managing the platform.

The project uses the following technologies:
- **Backend:** PHP 8.2, Laravel 12
- **Frontend:** Vite, Tailwind CSS, Bootstrap
- **Database:** The database is not explicitly defined in the configuration files, but Laravel's default is MySQL/MariaDB.

# Building and Running

## Prerequisites
- PHP 8.2 or higher
- Composer
- Node.js and npm

## Installation
1. Clone the repository.
2. Install PHP dependencies: `composer install`
3. Install front-end dependencies: `npm install`
4. Create a `.env` file by copying `.env.example`: `cp .env.example .env`
5. Generate an application key: `php artisan key:generate`
6. Configure your database in the `.env` file.
7. Run database migrations: `php artisan migrate`
8. Seed the database (optional): `php artisan db:seed`

## Development
To run the development server, which includes the backend, queue listener, and front-end asset compilation, use the following command:

```bash
composer run dev
```

This will start:
- The Laravel development server at `http://127.0.0.1:8000`
- The queue listener
- The Vite development server

## Testing
To run the test suite, use the following command:

```bash
composer test
```

# Development Conventions

## Coding Style
The project uses Laravel Pint for PHP code styling. To format your code, you can run:

```bash
./vendor/bin/pint
```

## Database Migrations
Database schema changes should be made through migration files. To create a new migration, use the following Artisan command:

```bash
php artisan make:migration create_new_table
```

## Seeding
The database can be seeded with dummy data using the `DatabaseSeeder`. To run the seeder, use the following command:

```bash
php artisan db:seed
```

You can also run specific seeders:

```bash
php artisan db:seed --class=SpotSeeder
```
