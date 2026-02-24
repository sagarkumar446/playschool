# BrightSteps Playschool

A complete Laravel playschool web application with a modern public website and a focused admin panel.

## Features

- Public website: Home, About, Admission, Activities, Events, Results search, Contact
- Admin panel: Dashboard, Admissions approval, Student management, Fee tracking, Results, Activities, Events
- Clean MVC, validation, and admin-only authentication
- Pastel, child-friendly UI with Bootstrap 5, custom CSS, and subtle animations

## Tech Stack

- Laravel (latest stable)
- Blade templates
- Bootstrap 5 + custom CSS/JS
- MySQL

## Local Setup

1. Install dependencies

```bash
composer install
```

If your environment is missing PHP extensions, enable `ext-dom` and `ext-xml` (required by dev tools), or run without dev dependencies:

```bash
composer install --no-dev
```

2. Configure environment

```bash
cp .env.example .env
```

Update database settings in `.env`:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=playschool
DB_USERNAME=root
DB_PASSWORD=secret
```

3. Generate app key

```bash
php artisan key:generate
```

4. Run migrations and seeders

```bash
php artisan migrate --seed
```

5. Start the app

```bash
php artisan serve
```

Open `http://127.0.0.1:8000`.

## Admin Login

- Email: `admin@playschool.test`
- Password: `Admin@123`

## Notes

- Admin routes are protected by a custom `admin` middleware.
- Seed data includes sample activities, events, admissions, one student, fee, and result.
