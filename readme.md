# LABCARE - Laboratory Test Management System (Laravel 10, Admin + User panel)

Full project (this folder is already complete - no need for `composer create-project`).

## Requirements
PHP 8.1+, Composer, MySQL

## Setup
1. `composer install`            (creates `vendor/` and `composer.lock`)
2. Create database:  `CREATE DATABASE labcare;`
3. Check `.env` (DB_USERNAME / DB_PASSWORD). If APP_KEY is empty run `php artisan key:generate`
4. `php artisan migrate --seed`
5. `php artisan serve`   ->  http://127.0.0.1:8000

Run tests: `php artisan test`

## Demo logins
| Role  | Username | Password  | Opens            |
|-------|----------|-----------|------------------|
| Admin | admin    | Admin@123 | /admin/dashboard |
| User  | jay      | User@123  | /user/dashboard  |

(Email also works instead of username. New users can register; they are always "user" role.)
