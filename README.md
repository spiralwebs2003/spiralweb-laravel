# Public Mural Condition Monitoring System

Laravel application for managing public mural inspections, follow-up priorities, reports, and PDF/Excel exports.

This repository is also a reusable Laravel project template. It keeps custom application files in standard Laravel locations so a new project created from it is ready to run and customize.

## Create a new project from this template

After this repository has been pushed to GitHub:

```bash
composer create-project muralwatch/mural-inspection-template my-new-project
cd my-new-project
copy .env.example .env
php artisan key:generate
```

For development from a Git clone:

```bash
git clone https://github.com/YOUR_USERNAME/mural-inspection-template.git
cd mural-inspection-template
composer install
npm install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
npm run build
```

Replace `YOUR_USERNAME` with your GitHub username and keep the Composer package name in `composer.json` consistent with the repository.

## Requirements

- PHP 8.2+
- Composer
- Node.js and npm
- SQLite (enabled by default) or another Laravel-supported database

## Setup

The template uses SQLite by default:

```bash
composer install
copy .env.example .env
php artisan key:generate
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
php artisan migrate --seed
npm install
npm run build
```

To use MySQL or another database, update the `DB_*` values in `.env` before running the migrations.

## Run

```bash
php artisan serve
```

Open `http://127.0.0.1:8000`.

## Demo administrator

- Email: `admin@mural.local`
- Username: `admin`
- Password: `Admin123!`
