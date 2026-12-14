# Belajar Laravel

A Laravel 12 learning project for practicing basic web application structure, routes, Blade views, and reusable layouts.

## What this project covers

- Route definitions in `routes/web.php`.
- Blade templates and a shared application layout.
- Welcome, profile, contact, and about pages.
- Laravel's default database and application configuration.
- A Vite and Tailwind CSS development setup.

## Tech stack

PHP 8.2+ · Laravel 12 · Blade · SQLite (default example configuration) · Vite · Tailwind CSS

## Prerequisites

- PHP 8.2 or newer with the required Laravel extensions and `pdo_sqlite`.
- Composer.
- Node.js and npm.

## Run locally

```bash
git clone https://github.com/RapssSukyy/belajar-laravel.git
cd belajar-laravel
composer install
php -r "file_exists('.env') || copy('.env.example', '.env');"
php artisan key:generate
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
php artisan migrate
npm install
npm run build
php artisan serve
```

Open [http://127.0.0.1:8000](http://127.0.0.1:8000). For frontend development, run `npm run dev` in another terminal.

## Project structure

| Path | Purpose |
| --- | --- |
| `routes/web.php` | Web routes |
| `resources/views/layouts/` | Shared layout |
| `resources/views/pages/` | Page templates |
| `database/migrations/` | Default Laravel database migrations |
| `tests/` | Laravel test scaffolding |

## Current scope

This is a learning repository rather than a production application. The current `/home` route references the `home` view, while the file is located at `pages/home.blade.php`; this is a view-path mismatch in the existing source.

For framework documentation, see [Laravel 12 Documentation](https://laravel.com/docs/12.x).
