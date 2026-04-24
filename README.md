# School Supplies POS

A Laravel 11 school supplies point-of-sale starter app with a pastel landing page, custom authentication, dashboard cards, and product CRUD.

This project does not use Laravel Breeze, Jetstream, Fortify, or any auth scaffolding package. Authentication is handled with simple custom controllers and Blade views.

## Features

- Landing page for a School Supplies POS system
- Custom login, registration, and logout
- Protected dashboard
- Product CRUD
- Product search by name or category
- Tailwind CSS styling through Vite
- MySQL database support

## Requirements

Install these before running the project locally:

- PHP 8.2 or newer
- Composer
- Node.js 18 or newer
- pnpm
- MySQL or MariaDB
- XAMPP for PHP and MySQL on Windows

## Local Installation

### 1. Get the project

Place the project in your local web folder. For XAMPP on Windows, a common path is:

```bash
c:\xampp\htdocs\rika
```

Then open a terminal in the project folder:

```bash
cd c:\xampp\htdocs\rika
```

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Install frontend dependencies

```bash
pnpm install
```

If you do not have pnpm installed:

```bash
npm install -g pnpm
pnpm install
```

### 4. Create the environment file

```bash
copy .env.example .env
```

### 5. Generate the app key

```bash
php artisan key:generate
```

### 6. Create the MySQL database

Start MySQL from XAMPP or your local MySQL service, then create a database named:

```sql
CREATE DATABASE rikasystem;
```

You can also create it from phpMyAdmin.

### 7. Configure `.env`

Update these values in `.env`:

```env
APP_NAME="ClassCart POS"
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=rikasystem
DB_USERNAME=root
DB_PASSWORD=
```

For XAMPP, the default MySQL username is usually `root` and the password is usually blank. Change these if your MySQL setup is different.

### 8. Run migrations

```bash
php artisan migrate
```

This creates the default Laravel tables plus the `products` table used by the dashboard CRUD.

### 9. Build frontend assets

For a normal local preview using compiled assets:

```bash
pnpm run build
```

For active frontend development with Vite hot reload:

```bash
pnpm run dev
```

Keep that terminal open while developing.

### 10. Start the Laravel server

Open another terminal and run:

```bash
php artisan serve
```

Visit:

```bash
http://127.0.0.1:8000
```

## First Login

There is no default admin account. Create your first user from:

```bash
http://127.0.0.1:8000/register
```

After registration, you will be redirected to the dashboard.

## Useful Routes

- Landing page: `http://127.0.0.1:8000`
- Login: `http://127.0.0.1:8000/login`
- Register: `http://127.0.0.1:8000/register`
- Dashboard: `http://127.0.0.1:8000/dashboard`
- Products: `http://127.0.0.1:8000/products`

Dashboard and product pages require login.

## Development Commands

Run tests:

```bash
php artisan test
```

Clear cached views:

```bash
php artisan view:clear
```

Clear Laravel caches:

```bash
php artisan optimize:clear
```

Check routes:

```bash
php artisan route:list
```

Check migration status:

```bash
php artisan migrate:status
```

## Troubleshooting

If styles do not load after running `pnpm run build`, check if `public/hot` exists. That file tells Laravel to use the Vite dev server. Delete it when using compiled assets:

```bash
del public\hot
```

If the database connection fails, confirm that MySQL is running and the `.env` database name, username, password, and port match your local setup.

If new routes or views do not appear, clear caches:

```bash
php artisan optimize:clear
php artisan view:clear
```
