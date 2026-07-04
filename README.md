# Library Platform

A Laravel 11 web application for managing a digital library with role-based access for admins, librarians, and students.

## Features
- Student registration and login
- Keyword-based book search
- Category-based filtering
- Book details and PDF downloads
- Librarian dashboard for adding and editing books
- Admin dashboard for managing users, categories, and downloads

## Requirements
- PHP 8.2+
- Composer
- MySQL
- Node.js (optional)

## Installation
```bash
git clone https://github.com/Thakur2005yash/Library-Platform.git
cd Library-Platform
composer install
cp .env.example .env
php artisan key:generate
```

Configure your database details in `.env`, then run:
```bash
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Open http://localhost:8000 in your browser.

## Demo Accounts
| Role | Email | Password |
|------|------|----------|
| Admin | admin@library.com | password |
| Librarian | librarian@library.com | password |
| Student | student@library.com | password |

## Tech Stack
- Laravel 11
- Blade templates
- MySQL
- Laravel Storage for PDF uploads
