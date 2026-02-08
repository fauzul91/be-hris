# HRIS Project - Features Documentation

## Overview

This document outlines all the new features added to the HRIS (Human Resource Information System) project.

## 🎯 Features Implemented

### 1. Employee Management

Complete employee lifecycle management system.

#### Models & Database

- **Employee Model** with full relationships to User, Payrolls, Attendance, and Leave Applications
- **Employees Table** with fields:
    - user_id (foreign key)
    - employee_id (unique ID/NIP)
    - phone, address, department, position
    - salary, allowance
    - status (active, inactive, on_leave, resigned)
    - hired_date, notes, timestamps

#### API Endpoints

```
GET    /api/admin/employees                 - List all employees
POST   /api/admin/employees                 - Create new employee
GET    /api/admin/employees/{id}            - Get employee details
PATCH  /api/admin/employees/{id}            - Update employee
DELETE /api/admin/employees/{id}            - Delete employee
GET    /api/admin/employees/department/{dept} - Get employees by department
GET    /api/admin/employees/status/active   - Get all active employees
GET    /api/employees/stats                 - Get employee statistics
GET    /api/employees/search?q=query        - Search employees
GET    /api/employees/{id}/attendance       - Get attendance history
```

#### Services & Logic

- **EmployeeService** provides:
    - CRUD operations
    - Department-based filtering
    - Status-based filtering
    - Average salary calculation
    - Attendance history retrieval
    - Search functionality

#### Enums

- **EmployeeStatus**: active, inactive, on_leave, resigned
- Each with label() and color() methods for UI

---

### 2. Payroll Otomatis (Automatic Payroll)

Automated salary calculation and payment processing system.

#### Models & Database

- **Payroll Model** - Monthly payroll records
    - employee_id (foreign key)
    - period_start, period_end
    - basic_salary, gross_salary, total_deduction, net_salary
    - status (draft, calculated, approved, paid)
    - paid_date, notes, timestamps

- **PayrollDetail Model** - Salary components (earnings & deductions)
    - payroll_id (foreign key)
    - component_name (e.g., "Bonus", "Tax")
    - component_type (earning or deduction)
    - amount, description

- **Attendance Model** - Daily attendance tracking
    - employee_id (foreign key)
    - attendance_date, clock_in, clock_out
    - status (present, absent, late, leave, sick)
    - notes, timestamps

#### Payroll Workflow

1. **Create**: Generate payroll for employees
2. **Calculate**: Auto-calculate gross salary, deductions, and net salary
3. **Approve**: Manager approval of calculated payroll
4. **Pay**: Mark as paid and record payment date

#### API Endpoints

```
GET    /api/admin/payrolls                     - List payrolls (with filters)
POST   /api/admin/payrolls                     - Create payroll
GET    /api/admin/payrolls/{id}                - Get payroll details
DELETE /api/admin/payrolls/{id}                - Delete payroll
POST   /api/admin/payrolls/{id}/add-component  - Add salary component
POST   /api/admin/payrolls/{id}/calculate      - Calculate payroll
POST   /api/admin/payrolls/{id}/approve        - Approve payroll
POST   /api/admin/payrolls/{id}/pay            - Process payment
GET    /api/admin/payrolls/{id}/slip           - Generate payroll slip
POST   /api/admin/payrolls/monthly/create      - Create all monthly payrolls
```

#### Services & Logic

- **PayrollService** provides:
    - Payroll CRUD operations
    - Automatic salary calculation
    - Component management (earnings & deductions)
    - Status workflow management
    - Payroll slip generation
    - Monthly payroll batch creation
    - Financial reporting

#### Enums

- **PayrollStatus**: draft, calculated, approved, paid
- **PayrollComponentType**: earning, deduction

#### Jobs & Commands

- **ProcessPayrollJob**: Queue job for background payroll processing
- **GenerateMonthlyPayroll**: Artisan command for monthly payroll generation
    ```bash
    php artisan payroll:generate-monthly --month=2 --year=2026
    ```

#### Payroll Slip Example

Generated payroll slip includes:

- Employee information
- Period details
- Salary breakdown (basic, gross, deductions)
- All components with amounts
- Payment date

---

### 3. HR Report & Analytics

Comprehensive reporting and analytics system for HR insights.

#### Models & Database

- **HRAnalytics Model** - Analytics snapshots
    - report_date, report_type (monthly, quarterly, annual)
    - Employee counts: total, active, inactive
    - Payroll metrics: total_payroll, average_salary
    - Attendance metrics: total_leaves, present_days, absent_days
    - employee_satisfaction score
    - department_stats (JSON)

#### Report Types & Endpoints

**1. Employee Statistics Report**

```
GET /api/admin/reports/employee-stats

Returns:
- Total employees count
- Active/Inactive/On-leave count
- Department breakdown
- Position breakdown
```

**2. Payroll Report**

```
GET /api/admin/reports/payroll?start_date=2026-02-01&end_date=2026-02-28

Returns:
- Period details
- Total gross salary
- Total deductions
- Total net salary
- Average net salary
- Status breakdown (draft, calculated, approved, paid)
- Detailed payroll for each employee
```

**3. Attendance Report**

```
GET /api/admin/reports/attendance?start_date=2026-02-01&end_date=2026-02-28

Returns:
- Total attendance records
- Status breakdown (present, absent, late, leave, sick)
- Employee-wise attendance with percentages
```

**4. Leave Analytics**

```
GET /api/admin/reports/leave-analytics?start_date=2026-02-01&end_date=2026-02-28

Returns:
- Total leave applications
- Status breakdown (pending, approved, rejected)
- Leave type breakdown with total days
```

**5. Department Analytics**

```
GET /api/admin/reports/department-analytics

Returns:
- Department list with:
  - Employee count
  - Average salary
  - Total salary
  - Positions in department
```

**6. Comprehensive Report**

```
GET /api/admin/reports/comprehensive?start_date=2026-02-01&end_date=2026-02-28

Returns all above reports combined:
- Employee stats
- Payroll report
- Attendance report
- Leave analytics
- Department analytics
```

#### Services & Logic

- **ReportService** provides:
    - Employee statistics generation
    - Payroll analysis and reporting
    - Attendance tracking and analysis
    - Leave application analytics
    - Department performance metrics
    - Comprehensive HR reporting
    - Analytics data persistence

#### Query Parameters

All date-based reports support:

- `start_date`: Start date (YYYY-MM-DD)
- `end_date`: End date (YYYY-MM-DD)

---

## 📋 Database Tables Created

1. **employees** - Employee master data
2. **payrolls** - Monthly payroll records
3. **payroll_details** - Salary components
4. **attendances** - Daily attendance records
5. **hr_analytics** - Analytics data snapshots

## 🔐 Authorization & Permissions

All endpoints are protected with:

- Authentication: `auth:sanctum` middleware
- Authorization: `role:admin` middleware for sensitive operations

Public endpoints (authenticated users):

- Employee search
- Employee statistics
- Personal attendance history

Admin-only endpoints:

- All employee CRUD operations
- All payroll operations
- All reports and analytics

## 🛠️ Additional Components Created

### Repositories & Interfaces

- **AttendanceRepositoryInterface**: Contract for Attendance data access
- **AttendanceRepository**: Implementation with statistics

### Request Validation Classes

- **StoreEmployeeRequest**: Employee creation validation
- **StorePayrollRequest**: Payroll creation validation
- **AddPayrollComponentRequest**: Component addition validation

### Enums

- **EmployeeStatus**: Employee status values
- **PayrollStatus**: Payroll workflow status
- **AttendanceStatus**: Attendance recording status
- **PayrollComponentType**: Salary component types

## 📚 Usage Examples

### Creating an Employee

```json
POST /api/admin/employees
Content-Type: application/json

{
  "user_id": 1,
  "employee_id": "EMP001",
  "phone": "08123456789",
  "address": "Jalan Sudirman No. 123",
  "department": "IT",
  "position": "Software Engineer",
  "salary": 5000000,
  "allowance": 1000000,
  "status": "active",
  "hired_date": "2026-01-01"
}
```

### Creating Monthly Payroll

```json
POST /api/admin/payrolls/monthly/create
Content-Type: application/json

{
  "month": 2,
  "year": 2026
}
```

### Adding Payroll Component

```json
POST /api/admin/payrolls/1/add-component
Content-Type: application/json

{
  "component_name": "Performance Bonus",
  "component_type": "earning",
  "amount": 500000,
  "description": "February bonus"
}
```

### Calculating Payroll

```
POST /api/admin/payrolls/1/calculate
```

### Generating Payroll Slip

```
GET /api/admin/payrolls/1/slip
```

### Getting Payroll Report

```
GET /api/admin/reports/payroll?start_date=2026-02-01&end_date=2026-02-28
```

## 🔄 Workflow Examples

### Complete Payroll Process

1. Create monthly payrolls: `POST /payrolls/monthly/create`
2. Add required components: `POST /payrolls/{id}/add-component`
3. Calculate salaries: `POST /payrolls/{id}/calculate`
4. Approve payrolls: `POST /payrolls/{id}/approve`
5. Process payment: `POST /payrolls/{id}/pay`
6. Generate slip: `GET /payrolls/{id}/slip`

### Running Monthly Payroll Command

```bash
# Current month/year
php artisan payroll:generate-monthly

# Specific month
php artisan payroll:generate-monthly --month=2 --year=2026
```

## 📊 Related Models & Relationships

```
User (1) ─── (Many) Employee
Employee (1) ─── (Many) Payroll
Employee (1) ─── (Many) Attendance
Employee (1) ─── (Many) LeaveApplication
Payroll (1) ─── (Many) PayrollDetail
```

## 🎨 Response Format

All API responses follow a consistent format:

### Success Response

```json
{
  "success": true,
  "message": "Operation successful",
  "data": { ... }
}
```

### Error Response

```json
{
  "success": false,
  "message": "Error description",
  "errors": { ... }
}
```

## 📝 Notes

- All financial calculations use `decimal(12, 2)` for precision
- Attendance dates are unique per employee (prevents duplicate entries)
- Payroll periods must have end_date after start_date
- Monthly payroll command can be scheduled via Laravel scheduler
- All timestamps are automatically managed by models

## 🚀 Future Enhancements

- Overtime calculation
- Leave quota management per employee
- Salary increment tracking
- Performance evaluation integration
- Tax calculation automation
- Export reports to PDF/Excel
- Employee self-service portal
- Mobile app integration

---

**Last Updated**: February 8, 2026
**Version**: 1.0
