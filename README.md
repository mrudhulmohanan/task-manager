# Task Manager

A small internal task manager built with Laravel. Users create projects, add tasks, assign them to teammates and tag them.

## Stack

- Laravel 12, PHP 8.2+
- MySQL
- Blade views

## Setup

```bash

git clone https://github.com/mrudhulmohanan/task-manager.git
cd task_manager

composer install
npm install && npm run build

cp .env.example .env
php artisan key:generate
```

Create an empty MySQL database and update these values in `.env`:

```
DB_DATABASE=task_manager
DB_USERNAME=root
DB_PASSWORD=
```

Then run:

```bash
php artisan migrate --seed
php artisan serve
```

## Test login

- Email: `test@example.com`
- Password: `Test@123`

- For other login password is `password`

## Tags

If a tag is attached to one or more tasks, it can't be deleted. The user sees an error message instead. I chose this so that tasks never silently lose their labels. A tag can be deleted once it is no longer used by any task.
