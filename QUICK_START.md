# HRIS Quick Start Guide

Mulai menggunakan HRIS dalam 5 menit! 🚀

## Prerequisites

- PHP 8.1+
- Composer
- MySQL atau SQLite
- Git

## Installation (5 menit)

### 1. Clone & Setup

```bash
git clone <repository-url>
cd be-hris
composer install
cp .env.example .env
php artisan key:generate
```

### 2. Database

```bash
# Update DB_DATABASE, DB_USERNAME, DB_PASSWORD di .env

php artisan migrate --seed
```

### 3. Start Server

```bash
php artisan serve
```

Server berjalan di `http://localhost:8000` ✅

---

## Login & Get Token

### Register User

```bash
curl -X POST http://localhost:8000/api/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123"
  }'
```

### Get Token (simpan untuk header)

Response akan berisi token:

```json
{
    "data": {
        "token": "your-api-token-here"
    }
}
```

Gunakan token di header semua request:

```
Authorization: Bearer your-api-token-here
```

---

## Quick Test Requests

### 1. List Employees

```bash
curl -X GET http://localhost:8000/api/admin/employees \
  -H "Authorization: Bearer YOUR_TOKEN"
```

### 2. Create Employee

```bash
curl -X POST http://localhost:8000/api/admin/employees \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "user_id": 2,
    "employee_id": "EMP001",
    "department": "IT",
    "position": "Developer",
    "salary": 5000000,
    "status": "active"
  }'
```

### 3. Create Monthly Payroll

```bash
curl -X POST http://localhost:8000/api/admin/payrolls/monthly/create \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "month": 2,
    "year": 2026
  }'
```

### 4. Generate Reports

```bash
# Employee Stats
curl -X GET http://localhost:8000/api/admin/reports/employee-stats \
  -H "Authorization: Bearer YOUR_TOKEN"

# Payroll Report
curl -X GET "http://localhost:8000/api/admin/reports/payroll?start_date=2026-02-01&end_date=2026-02-28" \
  -H "Authorization: Bearer YOUR_TOKEN"
```

---

## Artisan Commands

### Generate Monthly Payroll

```bash
php artisan payroll:generate-monthly --month=2 --year=2026
```

### Seed Database

```bash
php artisan db:seed --class=EmployeeSeeder
php artisan db:seed --class=PayrollSeeder
php artisan db:seed --class=AttendanceSeeder
```

### Fresh Database

```bash
php artisan migrate:refresh --seed
```

---

## File Structure Reference

```
be-hris/
├── app/Services/              # Business Logic
│   ├── EmployeeService.php
│   ├── PayrollService.php
│   └── ReportService.php
├── app/Models/                # Database Models
├── app/Http/Controllers/      # API Controllers
├── app/Enums/                 # Status Enums
├── database/migrations/       # Database Schemas
├── database/seeders/          # Test Data
├── routes/api.php             # API Routes
├── FEATURES.md                # Feature Details
├── API_DOCUMENTATION.md       # Complete API Reference
└── SETUP.md                   # Detailed Setup Guide
```

---

## Common Endpoints

### Employee Management

```
GET    /api/admin/employees              # List all
POST   /api/admin/employees              # Create
GET    /api/admin/employees/{id}         # View
PATCH  /api/admin/employees/{id}         # Update
DELETE /api/admin/employees/{id}         # Delete
```

### Payroll Management

```
GET    /api/admin/payrolls               # List
POST   /api/admin/payrolls               # Create
POST   /api/admin/payrolls/{id}/calculate    # Calculate
POST   /api/admin/payrolls/{id}/approve      # Approve
POST   /api/admin/payrolls/{id}/pay          # Pay
GET    /api/admin/payrolls/{id}/slip         # Slip
```

### Reports

```
GET    /api/admin/reports/employee-stats        # Employee Stats
GET    /api/admin/reports/payroll               # Payroll Report
GET    /api/admin/reports/attendance            # Attendance Report
GET    /api/admin/reports/leave-analytics      # Leave Analytics
GET    /api/admin/reports/department-analytics # Dept Stats
GET    /api/admin/reports/comprehensive        # All Reports
```

---

## Troubleshooting

### Database Error

```bash
# Check .env DB_* settings
# Ensure database exists
php artisan migrate
```

### Permission Denied

```bash
chmod -R 775 storage bootstrap/cache
```

### Cache Issues

```bash
php artisan cache:clear
php artisan config:clear
```

### Need Help?

1. Check `SETUP.md` for detailed setup
2. Check `API_DOCUMENTATION.md` for endpoints
3. Check `FEATURES.md` for feature details

---

## Sample Test Data

Setelah `php artisan migrate --seed`, Anda memiliki:

- ✅ 20 Employees (berbagai departemen)
- ✅ 3 bulan Payroll (sudah calculated)
- ✅ Realistic Attendance data
- ✅ Ready untuk testing

---

## Environment Setup

Minimal `.env` untuk development:

```env
APP_KEY=base64:...
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_DATABASE=hris_db
DB_USERNAME=root
DB_PASSWORD=
```

---

## API Token Testing

### With Postman

1. Create request to `/api/login`
2. Copy token from response
3. Add to Headers: `Authorization: Bearer {token}`

### With cURL

```bash
# Login & Save Token
TOKEN=$(curl -s -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@hris.test","password":"password"}' | \
  grep -o '"token":"[^"]*"' | cut -d'"' -f4)

# Use Token
curl -X GET http://localhost:8000/api/admin/employees \
  -H "Authorization: Bearer $TOKEN"
```

---

## Next Steps

1. **Read Full Documentation**
    - `API_DOCUMENTATION.md` - All endpoints
    - `FEATURES.md` - Feature overview
    - `SETUP.md` - Detailed setup

2. **Start Development**
    - Create endpoints for your needs
    - Add custom business logic
    - Extend with new features

3. **Deploy**
    - Follow deployment guide in `SETUP.md`
    - Configure production environment
    - Set up automated backups

---

## Need More Help?

📖 **Documentation Files**

- `FEATURES.md` - Feature details and usage
- `API_DOCUMENTATION.md` - Complete API reference
- `SETUP.md` - Installation and troubleshooting
- `IMPLEMENTATION_SUMMARY.md` - What was created

📧 **Contact Support**

- Check documentation first
- Review error messages carefully
- Check Laravel logs in `storage/logs/`

---

**Happy coding! 🎉**

Version: 1.0 | Last Updated: Feb 8, 2026
