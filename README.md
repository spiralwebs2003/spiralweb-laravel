# SpiralWeb Generic Laravel Template

A reusable Laravel 12 CRUD template with login, topics, reports, PDF export, Excel export, SQLite support, and numbered customization guides.

The default domain is intentionally neutral. Replace `Topic`, `topic`, and `TopicController` with your own project concept.

## Create a new project from this template

After this repository has been pushed to GitHub:

```bash
composer create-project spiralweb/spiralweb-laravel my-new-project
cd my-new-project
copy .env.example .env
php artisan key:generate
```

For development from a Git clone:

```bash
git clone https://github.com/spiralwebs2003/spiralweb-laravel.git
cd spiralweb-laravel
composer install
npm install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
npm run build
```

## Customization order

Follow the numbered `CUSTOMIZATION 1` through `CUSTOMIZATION 9` comments after extracting the template:

1. **Route name** — `routes/web.php`: rename `/topics` and resource names.
2. **Domain choices** — `app/Http/Controllers/TopicController.php`: categories and condition values.
3. **Model name and fields** — `app/Models/Topic.php`: rename the model and fillable fields.
4. **Database columns** — `database/migrations/2026_12_04_000002_create_topics_table.php`: rename table and columns.
5. **Demo login** — `database/seeders/DatabaseSeeder.php`: change the administrator email, username, and password.
6. **Seed records** — `database/seeders/DatabaseSeeder.php`: replace the example topic records.
7. **Post-login page** — `app/Http/Controllers/AuthController.php`: change the redirect route.
8. **Application brand** — `resources/views/layouts/app.blade.php`: title and sidebar text.
9. **Login brand** — `resources/views/auth/login.blade.php`: title and login card wording.

After renaming `Topic`, use matching names in the model, controller, route, views, migration, and seeder. For example:

```text
Topic        -> Book
topics       -> books
TopicController -> BookController
topic_code   -> book_code
topic_name   -> book_name
```

## Requirements

- PHP 8.2+
- Composer
- Node.js and npm
- SQLite (enabled by default) or another Laravel-supported database

## XAMPP / MySQL setup

1. Start Apache and MySQL in XAMPP.
2. Open phpMyAdmin and create a database named `spiralweb_template`, or change `DB_DATABASE` in `.env`.
3. Copy and configure the environment file:

```bash
composer install
copy .env.example .env
php artisan key:generate
npm install
npm run build
```

Then create the tables and demo administrator:

```bash
php artisan migrate --seed
```

The default XAMPP MySQL values are:

```text
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=spiralweb_template
DB_USERNAME=root
DB_PASSWORD=
```

## Run

```bash
php artisan serve
```

Open `http://127.0.0.1:8000`.

## Demo administrator

- Email: `admin@example.local`
- Username: `admin`
- Password: `Admin123!`

## Import and export

- Open **Reports** to upload `.xlsx`, `.xls`, or `.csv` files.
- Download **Topic Import Template** for the required column names.
- Import updates existing records with the same topic code and record date.
- PDF and Excel exports respect the selected report filters.

Import column names:

```text
Topic Code | Topic Name | Category | Record Date | Condition | Affected (%) | Record Notes
```
