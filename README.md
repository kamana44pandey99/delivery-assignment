# Delivery Order Assignment System

## Tech Stack
- Laravel 10
- PHP 8.1+
- MySQL
- Repository Pattern
- Service Layer
- Laravel Scheduler (Cron)

--------------------------------

## Installation & Setup

### 1. Clone Repository
git clone <repository-url>

### 2. Install Dependencies
composer install

### 3. Environment Setup
cp .env.example .env
php artisan key:generate

### 4. Run Migrations & Seeders
php artisan migrate:fresh --seed

### 5. Run Order Assignment (if you want to test on local)
php artisan app:assign-orders
