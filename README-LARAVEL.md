# Laravel 12 Default Project

This file describes the standard Laravel setup before SpiralWeb customizations are applied.

## Requirements

- PHP 8.2 or newer
- Composer
- Node.js and npm
- MySQL/MariaDB or SQLite

## Default setup

```bash
composer install
copy .env.example .env
php artisan key:generate
npm install
npm run build
```

Configure the database in `.env`, then create and seed tables:

```bash
php artisan migrate
php artisan db:seed
```

Start the application:

```bash
php artisan serve
```

Open `http://127.0.0.1:8000`.
