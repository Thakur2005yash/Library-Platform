# 📚 LibraryHub — Keyword-Based Exploration of Library Sources

A production-ready Laravel 11 web application for searching and exploring library resources using keyword-based discovery.

---

## 🚀 Quick Setup

### Requirements
- PHP 8.2+
- Composer
- MySQL 8.0+
- Node.js (optional, not required — pure CSS)

### Step-by-Step Installation

```bash
# 1. Clone / extract the project
cd library-app

# 2. Install PHP dependencies
composer install

# 3. Copy environment file
cp .env.example .env

# 4. Generate application key
php artisan key:generate

# 5. Configure your database in .env
#    DB_DATABASE=library_db
#    DB_USERNAME=root
#    DB_PASSWORD=your_password

# 6. Create the database (in MySQL)
#    CREATE DATABASE library_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

# 7. Run migrations
php artisan migrate

# 8. Seed demo data (optional but recommended)
php artisan db:seed

# 9. Create storage symlink for file uploads
php artisan storage:link

# 10. Start the development server
php artisan serve
```

Visit: **http://localhost:8000**

---

## 🔑 Demo Accounts (after seeding)

| Role      | Email                    | Password |
|-----------|--------------------------|----------|
| Admin     | admin@library.com        | password |
| Librarian | librarian@library.com    | password |
| Student   | student@library.com      | password |

---

## 🏗 Project Structure

```
library-app/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/
│   │   │   │   ├── AuthenticatedSessionController.php
│   │   │   │   └── RegisteredUserController.php
│   │   │   ├── AdminController.php
│   │   │   ├── HomeController.php
│   │   │   ├── LibrarianController.php
│   │   │   └── StudentController.php
│   │   ├── Middleware/
│   │   │   └── RoleMiddleware.php
│   │   └── Requests/Auth/LoginRequest.php
│   ├── Models/
│   │   ├── Book.php
│   │   ├── Category.php
│   │   ├── Download.php
│   │   └── User.php
│   └── Providers/
│       └── AppServiceProvider.php
├── bootstrap/
│   ├── app.php
│   └── providers.php
├── config/
│   ├── app.php
│   ├── auth.php
│   ├── cache.php
│   ├── database.php
│   ├── filesystems.php
│   ├── logging.php
│   ├── mail.php
│   └── session.php
├── database/
│   ├── migrations/
│   │   ├── create_users_table.php
│   │   ├── create_categories_table.php
│   │   ├── create_books_table.php
│   │   └── create_downloads_table.php
│   └── seeders/
│       └── DatabaseSeeder.php
├── public/
│   ├── css/
│   │   └── app.css          ← Custom CSS (no Bootstrap/Tailwind)
│   ├── .htaccess
│   └── index.php
├── resources/views/
│   ├── layouts/
│   │   ├── app.blade.php    ← Dashboard layout (sidebar)
│   │   └── public.blade.php ← Public layout (navbar)
│   ├── partials/
│   │   └── pagination.blade.php
│   ├── auth/
│   │   ├── login.blade.php
│   │   └── register.blade.php
│   ├── admin/
│   │   ├── dashboard.blade.php
│   │   ├── users/index.blade.php
│   │   ├── users/edit.blade.php
│   │   ├── categories/index.blade.php
│   │   ├── categories/create.blade.php
│   │   └── categories/edit.blade.php
│   ├── librarian/
│   │   ├── dashboard.blade.php
│   │   └── books/
│   │       ├── index.blade.php
│   │       ├── create.blade.php
│   │       └── edit.blade.php
│   ├── student/
│   │   ├── dashboard.blade.php
│   │   ├── search.blade.php
│   │   ├── book-detail.blade.php
│   │   └── downloads.blade.php
│   └── home.blade.php
├── routes/
│   ├── web.php
│   └── console.php
├── storage/
├── .env.example
├── artisan
├── composer.json
└── README.md
```

---

## 🧩 Features

### 👨‍🎓 Student
- Register & Login
- Keyword-based book search (title, author, keywords, description)
- Filter by category
- View book details
- Download PDF files
- Download history

### 📚 Librarian
- Dashboard with stats
- Add books with PDF upload
- Add searchable keywords
- Edit / Delete resources

### 🛠 Admin
- System dashboard (users, books, downloads, categories)
- Manage all users + role assignment
- Create / Edit / Delete categories
- Monitor download activity

---

## 🔍 Search System

Books are searched using **LIKE** queries across four fields:
- `title`
- `author`
- `keywords` (comma-separated tags)
- `description`

Query pattern: `WHERE title LIKE '%term%' OR author LIKE '%term%' OR keywords LIKE '%term%' OR description LIKE '%term%'`

---

## 🎨 Tech Stack

| Layer      | Technology                    |
|------------|-------------------------------|
| Backend    | Laravel 11                    |
| Frontend   | Blade Templates               |
| Styling    | Custom CSS (Flexbox/Grid)     |
| Database   | MySQL                         |
| Auth       | Laravel Breeze (custom impl.) |
| Files      | Laravel Storage (PDF uploads) |

**Theme Colors:** Dark Blue `#0d2137` · Orange `#f47b20` · White `#ffffff`

---

## 🔐 Security

- Role-based middleware (`role:student`, `role:librarian`, `role:admin`)
- CSRF protection on all forms
- PDF-only file upload validation (max 20MB)
- Route protection against unauthorized access
- Password hashing via Laravel's `Hash` facade

---

## 📁 File Uploads

PDF files are stored in `storage/app/public/books/` and served via:
```
http://localhost:8000/storage/books/filename.pdf
```

The `php artisan storage:link` command creates the required symlink from `public/storage` → `storage/app/public`.
