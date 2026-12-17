# UniFlow — Kathmandu University Portal

A university portal for Kathmandu University connecting students, teachers
and administrators. Built with PHP + MySQL, designed to run on XAMPP.

## Features

- Public landing page with university announcements
- Role-based login (student, teacher, admin, super_admin)
- Role-based portals: Student, Teacher, Admin, Super Admin
- Super admin portal: people management, announcements, events, system settings
- MySQL database with users, events, announcements, registrations,
  settings and activity log tables

## Requirements

- XAMPP (Apache + MySQL) or any PHP 8+ / MySQL setup
- PHP extensions: `mysqli`, `mbstring`

## Setup

1. Place the project folder in `htdocs` (e.g. `C:\xampp\htdocs\UniFlow`).
2. Start **Apache** and **MySQL** from the XAMPP control panel.
3. Create the database and tables:

   ```bash
   mysql -u root < database/schema.sql
   ```

   Or import `database/schema.sql` via phpMyAdmin.

4. Open http://localhost/UniFlow/ in your browser.

## Database configuration

Edit `config/db.php` if your credentials differ:

```php
$host = "localhost";
$port = 3306;
$username = "root";
$password = "";
$database = "uniflow_db";
```

## Default super admin account

| Field    | Value          |
|----------|----------------|
| Username | `superadmin`   |
| Password | `UniFlow@123`  |

To create the first super admin (only works when none exists):

```
http://localhost/UniFlow/superadmin/create_superadmin.php
```

To reset the super admin password, run `reset_admin_password.php` once,
then delete it.

## Project structure

```
UniFlow/
├── index.php                  Public landing page
├── auth/
│   └── login.php              Login (role-based redirect)
├── config/
│   └── db.php                 Database connection
├── assets/css/
│   ├── landing.css            Landing page styles
│   ├── auth.css               Login page styles
│   └── portal.css             Shared portal layout styles
├── database/
│   └── schema.sql             Full database schema
├── admin/index.php            Admin portal (placeholder)
├── teacher/index.php          Teacher portal (placeholder)
├── student/index.php          Student portal (placeholder)
└── superadmin/                Super admin portal
    ├── includes/              Shared auth/header/footer
    ├── dashboard.php          Overview
    ├── people.php             People management
    ├── add_person.php         Create portal accounts
    ├── announcements.php      Manage announcements
    ├── events.php             View events & registrations
    ├── settings.php           System settings
    ├── about.php              About page
    └── create_superadmin.php  Initial super admin setup
```

## Design

UI follows the UniFlow Figma design system:

- Navy `#0F2842` sidebar, primary blue `#245B90`
- Background `#F4F6F9`, white cards, `#DFE4EB` borders
- Flat colors — no gradients

## Security notes

- Passwords are hashed with `password_hash()` / verified with `password_verify()`
- All SQL queries use prepared statements
- Output is escaped with `htmlspecialchars()`
- Delete or protect `check_login.php`, `reset_admin_password.php` and
  `create_superadmin.php` after initial setup
