# TaskFlow - Laravel Task Manager

A full-featured task management application built with Laravel and Bootstrap.

## Features
- User Authentication (Register/Login/Logout)
- Create, Read, Update, Delete tasks (CRUD)
- Filter tasks by status and priority
- Dashboard with task statistics
- Responsive design with Bootstrap 5

## Tech Stack
- **Backend:** PHP 8.1+, Laravel 10
- **Frontend:** Blade Templates, Bootstrap 5
- **Database:** MySQL

## Setup Instructions

```bash
# 1. Clone the repo
git clone <your-repo-url>
cd task-manager

# 2. Install dependencies
composer install

# 3. Copy env file
cp .env.example .env

# 4. Configure database in .env
DB_DATABASE=taskflow
DB_USERNAME=root
DB_PASSWORD=

# 5. Generate key & run migrations
php artisan key:generate
php artisan migrate

# 6. Start server
php artisan serve
```

## Database Design
- **users** - id, name, email, password
- **tasks** - id, user_id, title, description, status, priority, due_date

## Key Concepts Used
- Laravel Eloquent ORM
- Form Validation
- Blade Templating
- Route Resource (RESTful routing)
- Auth Middleware
- Pagination
