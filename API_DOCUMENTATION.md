# HRIS API Documentation

## Base URL

```
http://localhost:8000/api
```

## Authentication

All endpoints (except auth endpoints) require authentication using Bearer token via Sanctum.

### Header Format

```
Authorization: Bearer {token}
```

---

## Authentication Endpoints

### Register

```
POST /register
Content-Type: application/json

{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "password_confirmation": "password123"
}

Response: 200 OK
{
  "success": true,
  "message": "User registered successfully",
  "data": {
    "user": { user object },
    "token": "authorization_token"
  }
}
```

### Login

```
POST /login
Content-Type: application/json

{
  "email": "john@example.com",
  "password": "password123"
}

Response: 200 OK
{
  "success": true,
  "message": "Login successful",
  "data": {
    "user": { user object },
    "token": "authorization_token"
  }
}
```

### Logout

```
POST /logout
Headers: Authorization: Bearer {token}

Response: 200 OK
{
  "success": true,
  "message": "Logged out successfully",
  "data": {}
}
```

---

## Employee Management Endpoints

### List All Employees

```
GET /admin/employees?per_page=15
Headers: Authorization: Bearer {token}, Role: admin

Query Parameters:
- per_page: Number of items per page (optional, default: 15)

Response: 200 OK
{
  "success": true,
  "message": "Employees retrieved successfully",
  "data": {
    "data": [ employee objects ],
    "pagination": { pagination data }
  }
}
```

### Get Employee by ID

```
GET /admin/employees/{id}
Headers: Authorization: Bearer {token}, Role: admin

Response: 200 OK
{
  "success": true,
  "message": "Employee retrieved successfully",
  "data": {
    "id": 1,
    "user_id": 1,
    "employee_id": "EMP0001",
    "phone": "08123456789",
    "address": "Jalan Sudirman No. 123",
    "department": "IT",
    "position": "Software Engineer",
    "salary": 5000000,
    "allowance": 1000000,
    "status": "active",
    "hired_date": "2026-01-01T00:00:00Z",
    "payrolls": [],
    "attendances": [],
    "leave_applications": []
  }
}
```

### Create Employee

```
POST /admin/employees
Headers: Authorization: Bearer {token}, Content-Type: application/json, Role: admin

{
  "user_id": 1,
  "employee_id": "EMP0001",
  "phone": "08123456789",
  "address": "Jalan Sudirman No. 123",
  "department": "IT",
  "position": "Software Engineer",
  "salary": 5000000,
  "allowance": 1000000,
  "status": "active",
  "hired_date": "2026-01-01",
  "notes": "Senior Developer"
}

Response: 201 Created
{
  "success": true,
  "message": "Employee created successfully",
  "data": { employee object }
}
```

### Update Employee

```
PATCH /admin/employees/{id}
Headers: Authorization: Bearer {token}, Content-Type: application/json, Role: admin

{
  "position": "Lead Developer",
  "salary": 6000000,
  "allowance": 1500000
}

Response: 200 OK
{
  "success": true,
  "message": "Employee updated successfully",
  "data": {}
}
```

### Delete Employee

```
DELETE /admin/employees/{id}
Headers: Authorization: Bearer {token}, Role: admin

Response: 200 OK
{
  "success": true,
  "message": "Employee deleted successfully",
  "data": {}
}
```

### Get Employees by Department

```
GET /admin/employees/department/{department}
Headers: Authorization: Bearer {token}, Role: admin

Response: 200 OK
{
  "success": true,
  "message": "Employees retrieved successfully",
  "data": [ employee objects ]
}
```

### Get Active Employees

```
GET /admin/employees/status/active
Headers: Authorization: Bearer {token}, Role: admin

Response: 200 OK
{
  "success": true,
  "message": "Active employees retrieved successfully",
  "data": {
    "count": 20,
    "employees": [ employee objects ]
  }
}
```

### Search Employees

```
GET /employees/search?q=query
Headers: Authorization: Bearer {token}

Query Parameters:
- q: Search query (employee_id, position, department, name, or email)

Response: 200 OK
{
  "success": true,
  "message": "Search results retrieved successfully",
  "data": [ matching employee objects ]
}
```

### Get Employee Statistics

```
GET /employees/stats
Headers: Authorization: Bearer {token}

Response: 200 OK
{
  "success": true,
  "message": "Employee statistics retrieved successfully",
  "data": {
    "total_employees": 20,
    "active_employees": 18,
    "inactive_employees": 2,
    "average_salary": 10500000
  }
}
```

### Get Employee Attendance History

```
GET /employees/{id}/attendance?start_date=2026-02-01&end_date=2026-02-28
Headers: Authorization: Bearer {token}

Query Parameters:
- start_date: Start date (optional, format: YYYY-MM-DD)
- end_date: End date (optional, format: YYYY-MM-DD)

Response: 200 OK
{
  "success": true,
  "message": "Attendance history retrieved successfully",
  "data": [
    {
      "id": 1,
      "employee_id": 1,
      "attendance_date": "2026-02-01",
      "clock_in": "08:30:00",
      "clock_out": "17:30:00",
      "status": "present",
      "notes": null
    }
  ]
}
```

---

## Payroll Management Endpoints

### List Payrolls

```
GET /admin/payrolls?employee_id=1&start_date=2026-02-01&end_date=2026-02-28
Headers: Authorization: Bearer {token}, Role: admin

Query Parameters:
- employee_id: Filter by employee (optional)
- start_date: Filter by period start (optional)
- end_date: Filter by period end (optional)

Response: 200 OK
{
  "success": true,
  "message": "Payrolls retrieved successfully",
  "data": {
    "data": [ payroll objects ],
    "pagination": { pagination data }
  }
}
```

### Get Payroll by ID

```
GET /admin/payrolls/{id}
Headers: Authorization: Bearer {token}, Role: admin

Response: 200 OK
{
  "success": true,
  "message": "Payroll retrieved successfully",
  "data": {
    "id": 1,
    "employee_id": 1,
    "employee": { employee object },
    "period_start": "2026-02-01",
    "period_end": "2026-02-28",
    "basic_salary": 5000000,
    "gross_salary": 6000000,
    "total_deduction": 300000,
    "net_salary": 5700000,
    "status": "calculated",
    "paid_date": null,
    "details": [ payroll detail objects ]
  }
}
```

### Create Payroll

```
POST /admin/payrolls
Headers: Authorization: Bearer {token}, Content-Type: application/json, Role: admin

{
  "employee_id": 1,
  "period_start": "2026-02-01",
  "period_end": "2026-02-28",
  "basic_salary": 5000000
}

Response: 201 Created
{
  "success": true,
  "message": "Payroll created successfully",
  "data": { payroll object }
}
```

### Add Payroll Component

```
POST /admin/payrolls/{id}/add-component
Headers: Authorization: Bearer {token}, Content-Type: application/json, Role: admin

{
  "component_name": "Performance Bonus",
  "component_type": "earning",
  "amount": 500000,
  "description": "February bonus"
}

Response: 201 Created
{
  "success": true,
  "message": "Component added successfully",
  "data": { payroll detail object }
}
```

### Calculate Payroll

```
POST /admin/payrolls/{id}/calculate
Headers: Authorization: Bearer {token}, Role: admin

Response: 200 OK
{
  "success": true,
  "message": "Payroll calculated successfully",
  "data": { updated payroll object with calculated values }
}
```

### Approve Payroll

```
POST /admin/payrolls/{id}/approve
Headers: Authorization: Bearer {token}, Role: admin

Response: 200 OK
{
  "success": true,
  "message": "Payroll approved successfully",
  "data": { updated payroll object with status: approved }
}
```

### Process Payment

```
POST /admin/payrolls/{id}/pay
Headers: Authorization: Bearer {token}, Role: admin

Response: 200 OK
{
  "success": true,
  "message": "Payroll paid successfully",
  "data": { updated payroll object with status: paid }
}
```

### Generate Payroll Slip

```
GET /admin/payrolls/{id}/slip
Headers: Authorization: Bearer {token}, Role: admin

Response: 200 OK
{
  "success": true,
  "message": "Payroll slip generated successfully",
  "data": {
    "employee_name": "John Doe",
    "employee_id": "EMP0001",
    "position": "Software Engineer",
    "department": "IT",
    "period": "Feb 2026 - Feb 2026",
    "basic_salary": 5000000,
    "gross_salary": 6000000,
    "total_deduction": 300000,
    "net_salary": 5700000,
    "components": [ payroll detail objects ],
    "paid_date": null
  }
}
```

### Delete Payroll

```
DELETE /admin/payrolls/{id}
Headers: Authorization: Bearer {token}, Role: admin

Response: 200 OK
{
  "success": true,
  "message": "Payroll deleted successfully",
  "data": {}
}
```

### Create Monthly Payroll

```
POST /admin/payrolls/monthly/create
Headers: Authorization: Bearer {token}, Content-Type: application/json, Role: admin

{
  "month": 2,
  "year": 2026
}

Response: 201 Created
{
  "success": true,
  "message": "Monthly payrolls created successfully",
  "data": {
    "count": 20,
    "payrolls": [ payroll objects ]
  }
}
```

---

## Report & Analytics Endpoints

### Employee Statistics Report

```
GET /admin/reports/employee-stats
Headers: Authorization: Bearer {token}, Role: admin

Response: 200 OK
{
  "success": true,
  "message": "Employee statistics report retrieved successfully",
  "data": {
    "total_employees": 20,
    "active_employees": 18,
    "inactive_employees": 2,
    "on_leave_employees": 0,
    "department_breakdown": [
      { "department": "IT", "count": 5 },
      { "department": "HR", "count": 3 }
    ],
    "position_breakdown": [
      { "position": "Manager", "count": 4 },
      { "position": "Staff", "count": 8 }
    ],
    "generated_at": "2026-02-08T19:00:00Z"
  }
}
```

### Payroll Report

```
GET /admin/reports/payroll?start_date=2026-02-01&end_date=2026-02-28
Headers: Authorization: Bearer {token}, Role: admin

Response: 200 OK
{
  "success": true,
  "message": "Payroll report retrieved successfully",
  "data": {
    "period": {
      "start": "2026-02-01",
      "end": "2026-02-28"
    },
    "total_employees_payroll": 20,
    "total_gross_salary": 120000000,
    "total_deduction": 6000000,
    "total_net_salary": 114000000,
    "average_net_salary": 5700000,
    "status_breakdown": {
      "paid": 20,
      "approved": 0,
      "calculated": 0,
      "draft": 0
    },
    "payroll_details": [
      {
        "employee_name": "John Doe",
        "position": "Software Engineer",
        "department": "IT",
        "gross_salary": 6000000,
        "deduction": 300000,
        "net_salary": 5700000,
        "status": "paid"
      }
    ],
    "generated_at": "2026-02-08T19:00:00Z"
  }
}
```

### Attendance Report

```
GET /admin/reports/attendance?start_date=2026-02-01&end_date=2026-02-28
Headers: Authorization: Bearer {token}, Role: admin

Response: 200 OK
{
  "success": true,
  "message": "Attendance report retrieved successfully",
  "data": {
    "period": {
      "start": "2026-02-01",
      "end": "2026-02-28"
    },
    "total_records": 400,
    "status_breakdown": {
      "present": 320,
      "absent": 40,
      "late": 20,
      "leave": 15,
      "sick": 5
    },
    "employee_attendance": {
      "1": {
        "total_days": 20,
        "present": 18,
        "absent": 1,
        "late": 1,
        "percentage": 90
      }
    },
    "generated_at": "2026-02-08T19:00:00Z"
  }
}
```

### Leave Analytics Report

```
GET /admin/reports/leave-analytics?start_date=2026-02-01&end_date=2026-02-28
Headers: Authorization: Bearer {token}, Role: admin

Response: 200 OK
{
  "success": true,
  "message": "Leave analytics report retrieved successfully",
  "data": {
    "period": {
      "start": "2026-02-01",
      "end": "2026-02-28"
    },
    "total_applications": 15,
    "status_breakdown": {
      "approved": 12,
      "pending": 2,
      "rejected": 1
    },
    "leave_type_breakdown": {
      "annual": {
        "count": 8,
        "total_days": 16
      },
      "sick": {
        "count": 5,
        "total_days": 5
      }
    },
    "total_leave_days": 21,
    "generated_at": "2026-02-08T19:00:00Z"
  }
}
```

### Department Analytics Report

```
GET /admin/reports/department-analytics
Headers: Authorization: Bearer {token}, Role: admin

Response: 200 OK
{
  "success": true,
  "message": "Department analytics retrieved successfully",
  "data": {
    "departments": [
      {
        "name": "IT",
        "employee_count": 5,
        "average_salary": 5500000,
        "total_salary": 27500000,
        "positions": ["Developer", "Manager", "Analyst"]
      }
    ],
    "total_departments": 6,
    "generated_at": "2026-02-08T19:00:00Z"
  }
}
```

### Comprehensive Report

```
GET /admin/reports/comprehensive?start_date=2026-02-01&end_date=2026-02-28
Headers: Authorization: Bearer {token}, Role: admin

Response: 200 OK
{
  "success": true,
  "message": "Comprehensive HR report retrieved successfully",
  "data": {
    "employee_stats": { ... },
    "payroll_report": { ... },
    "attendance_report": { ... },
    "leave_analytics": { ... },
    "department_analytics": { ... },
    "generated_at": "2026-02-08T19:00:00Z"
  }
}
```

---

## Error Responses

### 400 Bad Request

```json
{
    "success": false,
    "message": "Error description",
    "errors": {
        "field_name": ["error message"]
    }
}
```

### 401 Unauthorized

```json
{
    "success": false,
    "message": "Unauthorized",
    "errors": {}
}
```

### 403 Forbidden

```json
{
    "success": false,
    "message": "Forbidden - Insufficient permissions",
    "errors": {}
}
```

### 404 Not Found

```json
{
    "success": false,
    "message": "Resource not found",
    "errors": {}
}
```

### 422 Unprocessable Entity (Validation Error)

```json
{
    "success": false,
    "message": "Validation failed",
    "errors": {
        "email": ["Email is required"],
        "password": ["Password must be at least 8 characters"]
    }
}
```

### 500 Internal Server Error

```json
{
    "success": false,
    "message": "Internal server error",
    "errors": {}
}
```

---

## Status Codes

| Code | Meaning               |
| ---- | --------------------- |
| 200  | OK                    |
| 201  | Created               |
| 400  | Bad Request           |
| 401  | Unauthorized          |
| 403  | Forbidden             |
| 404  | Not Found             |
| 422  | Unprocessable Entity  |
| 500  | Internal Server Error |

---

**API Version**: 1.0
**Last Updated**: February 8, 2026
