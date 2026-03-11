# Varsha Fashion - Laravel 11 Conversion

This project is a Laravel 11 conversion of the legacy PHP app located at:
- `/Applications/MAMP/htdocs/varsha-fashion-master`

UI theme integrated from:
- `/Users/jigar/Main/sneat-bootstrap-html-admin-template-free-main`

## What Was Converted

- Legacy login flow (email + numeric password)
- Role-based menu and access
  - `1` Admin
  - `2` Employee
  - `3` Customer
  - `4` Working Partner
  - `5` Supplier
- Admin user creation
- Module flows for:
  - Employee salary (`emp_salary`)
  - Customer goods (`cust_goods`)
  - Working partner goods (`wp_goods`)
  - Supplier goods (`suppliement`)
- Date filtering and delete actions

## Database

Laravel migrations were created to match legacy `project.sql` tables:
- `user`
- `emp_salary`
- `cust_goods`
- `wp_goods`
- `suppliement`

Seed data from the legacy SQL is included in `VarshaFashionSeeder`.

## Run Instructions

1. Open project
```bash
cd "/Users/jigar/Documents/New project/varsha-fashion-laravel12"
```

2. Check `.env` DB settings (default is MAMP-style local MySQL):
- `DB_PORT=8889`
- `DB_DATABASE=project`
- `DB_USERNAME=root`
- `DB_PASSWORD=root`

3. Run migration + seed
```bash
php artisan migrate:fresh --seed
```

4. Start server
```bash
php artisan serve
```

5. Open app
- `http://127.0.0.1:8000/varsha/login`

## Default Admin Login

From legacy sample data:
- Email: `jigarjoshi@gmail.com`
- Password: `123456`

## Main Routes

- Login: `/varsha/login`
- Dashboard: `/varsha/dashboard`
- Add user (admin): `/varsha/users/create`
- Employee table: `/varsha/employee/users`
- Customer table: `/varsha/customer/users`
- Working partner table: `/varsha/partner/users`
- Supplier table: `/varsha/supplier/users`

## Project Cleanup

All previously copied Visitor Management System (VMS) routes, controllers, models, views, language files, and seeders were removed from this project to keep it fully isolated for Varsha Fashion only.
