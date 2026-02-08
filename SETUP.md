# HRIS Project Setup Guide

This guide will walk you through the setup process for the HRIS (Human Resource Information System) project.

## Prerequisites

Before you begin, make sure you have the following installed:

- PHP 8.1 or higher
- Composer
- MySQL or SQLite
- Git
- Node.js and npm (for frontend)

## Installation Steps

### 1. Clone the Repository

```bash
git clone <repository-url>
cd be-hris
```

### 2. Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install JavaScript dependencies
npm install
```

### 3. Environment Configuration

```bash
# Copy the example environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

Edit the `.env` file and configure:

```env
# Database Configuration
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hris_db
DB_USERNAME=root
DB_PASSWORD=

# If using SQLite instead, use:
DB_CONNECTION=sqlite
DB_DATABASE=/full/path/to/database.sqlite

# Application Settings
APP_NAME="HRIS"
APP_URL=http://localhost:8000
FRONTEND_URL=http://localhost:3000

# Mail Configuration (if needed)
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
```

### 4. Database Setup

#### Create Database (MySQL)

```bash
# Using MySQL command line
mysql -u root -p
> CREATE DATABASE hris_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
> EXIT;
```

#### Run Migrations

```bash
# Run database migrations
php artisan migrate

# Or with seeding
php artisan migrate --seed
```

This will create all necessary tables:

- users
- employees
- payrolls
- payroll_details
- attendances
- hr_analytics
- And other related tables

### 5. Seed Database with Test Data (Optional)

To populate the database with sample data:

```bash
php artisan db:seed

# Or seed specific seeders
php artisan db:seed --class=EmployeeSeeder
php artisan db:seed --class=PayrollSeeder
php artisan db:seed --class=AttendanceSeeder
```

This creates:

- 20 sample employees across 6 departments
- 3 months of payroll records (paid and calculated)
- Realistic attendance data with various statuses

### 6. Create Admin User (if needed)

If you need to create an admin user for testing:

```bash
php artisan tinker

# In tinker shell:
$user = \App\Models\User::create([
    'name' => 'Admin User',
    'email' => 'admin@hris.test',
    'password' => bcrypt('password'),
]);

$user->assignRole('admin');

exit
```

### 7. Start the Development Server

```bash
# Terminal 1 - Start Laravel development server
php artisan serve

# Terminal 2 - Start frontend development server (if applicable)
npm run dev

# Optional: Run queue worker (for background jobs)
php artisan queue:work
```

The application will be available at: `http://localhost:8000`

## Artisan Commands

### Generate Monthly Payroll

```bash
# Generate for current month
php artisan payroll:generate-monthly

# Generate for specific month/year
php artisan payroll:generate-monthly --month=2 --year=2026
```

### Run Migrations

```bash
# Run all pending migrations
php artisan migrate

# Rollback last batch
php artisan migrate:rollback

# Reset all migrations
php artisan migrate:reset

# Refresh database (reset + migrate + seed)
php artisan migrate:refresh --seed
```

### Database Seeding

```bash
# Run all seeders
php artisan db:seed

# Run specific seeder
php artisan db:seed --class=EmployeeSeeder

# Seed production database (with confirmation)
php artisan db:seed --force
```

### Cache Commands

```bash
# Clear all caches
php artisan cache:clear

# Clear config cache
php artisan config:clear

# Rebuild application cache
php artisan optimize
```

## Environment Variables Reference

### Essential Variables

```env
APP_NAME=HRIS
APP_ENV=local
APP_KEY=base64:your-key-here
APP_DEBUG=true
APP_URL=http://localhost:8000

# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hris_db
DB_USERNAME=root
DB_PASSWORD=

# OAuth (if configured)
GOOGLE_CLIENT_ID=your-client-id
GOOGLE_CLIENT_SECRET=your-client-secret

# Redis (if using cache/queue)
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379
```

## File Structure

```
be-hris/
├── app/
│   ├── Console/Commands/          # Artisan commands
│   │   └── GenerateMonthlyPayroll.php
│   ├── Enums/                     # PHP Enums
│   │   ├── EmployeeStatus.php
│   │   ├── PayrollStatus.php
│   │   ├── AttendanceStatus.php
│   │   └── PayrollComponentType.php
│   ├── Http/
│   │   ├── Controllers/Api/       # API Controllers
│   │   ├── Requests/              # Form Requests
│   │   └── Resources/             # API Resources
│   ├── Interfaces/                # Contracts/Interfaces
│   ├── Jobs/                      # Queue Jobs
│   ├── Models/                    # Eloquent Models
│   ├── Repositories/              # Repository Pattern
│   ├── Services/                  # Business Logic
│   └── Traits/                    # Shared Traits
├── database/
│   ├── migrations/                # Database Migrations
│   ├── seeders/                   # Database Seeders
│   └── factories/                 # Model Factories
├── routes/
│   ├── api.php                    # API Routes
│   ├── web.php                    # Web Routes
│   └── console.php                # Console Routes
├── storage/                       # Application Storage
├── tests/                         # Test Files
├── .env.example                   # Environment Template
├── API_DOCUMENTATION.md           # API Reference
├── FEATURES.md                    # Features Documentation
└── README.md                      # Project README
```

## Database Schema

### Key Tables

#### employees

- id (PK)
- user_id (FK) → users
- employee_id (unique)
- phone, address, department, position
- salary, allowance
- status, hired_date, notes

#### payrolls

- id (PK)
- employee_id (FK) → employees
- period_start, period_end
- basic_salary, gross_salary, total_deduction, net_salary
- status, paid_date, notes

#### payroll_details

- id (PK)
- payroll_id (FK) → payrolls
- component_name, component_type
- amount, description

#### attendances

- id (PK)
- employee_id (FK) → employees
- attendance_date, clock_in, clock_out
- status, notes

#### hr_analytics

- id (PK)
- report_date, report_type
- Various metrics and statistics
- department_stats (JSON)

## API Testing

### Using Postman

1. Import the API collection (if available)
2. Set up environment variables:
    - `BASE_URL`: http://localhost:8000/api
    - `TOKEN`: Your Bearer token from login

### Using cURL

```bash
# Login
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@hris.test","password":"password"}'

# Use returned token in subsequent requests
curl -X GET http://localhost:8000/api/admin/employees \
  -H "Authorization: Bearer YOUR_TOKEN"
```

### Using Laravel Tinker

```bash
php artisan tinker

# Create a user and get token
$user = User::find(1);
$token = $user->createToken('API Token')->plainTextToken;
echo $token;
```

## Troubleshooting

### Permission Denied Errors

```bash
# Fix storage permissions
chmod -R 775 storage bootstrap/cache

# On Windows, you may need to adjust folder permissions via GUI
```

### Database Connection Error

- Verify credentials in `.env`
- Ensure database server is running
- Check database name matches

### Migration Errors

```bash
# Rollback and try again
php artisan migrate:rollback
php artisan migrate --seed
```

### Cache Issues

```bash
php artisan cache:clear
php artisan config:clear
php artisan optimize
```

### Permission Errors with Roles

```bash
# Regenerate permissions
php artisan permission:create-permission-routes
```

## Queue Processing (Background Jobs)

For background payroll processing:

```bash
# Start queue worker
php artisan queue:work

# With specific queue
php artisan queue:work redis --queue=payroll

# In production, use supervisor or similar
```

## Deployment

### Before Deploying

1. Run tests:

    ```bash
    php artisan test
    ```

2. Build frontend (if applicable):

    ```bash
    npm run build
    ```

3. Cache configuration:
    ```bash
    php artisan config:cache
    php artisan route:cache
    ```

### Deployment Steps

1. Set production environment variables in `.env`
2. Set `APP_DEBUG=false`
3. Set `APP_ENV=production`
4. Run migrations: `php artisan migrate --force`
5. Configure web server (Nginx/Apache)
6. Set up SSL certificate
7. Configure queue processing
8. Set up backups

## Support & Documentation

For more information:

- API Documentation: See `API_DOCUMENTATION.md`
- Features Overview: See `FEATURES.md`
- Laravel Documentation: https://laravel.com/docs
- Spatie Permissions: https://spatie.be/docs/laravel-permission/v6/introduction

## License

This project is the property of the organization. Unauthorized use or distribution is prohibited.

---

**Last Updated**: February 8, 2026
**Version**: 1.0
