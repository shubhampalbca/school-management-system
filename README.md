# School Management System (Laravel 12)

A comprehensive, single-school **School Management System** built with Laravel 12. This project covers Milestones 1–4, including authentication, role-based access control, academic management, student admission, parent management, and teacher management.

> **Project Status:** Milestones 1–4 implemented. Testing and runtime verification are pending.

## Overview

The School Management System is designed to simplify day-to-day school administration through a centralized web application.

It provides secure authentication, role-based dashboards, academic configuration, student admissions, guardian management, and teacher administration.

This repository contains an **overlay package** with only the customized and additional files required for the project. It must be applied to a fresh Laravel 12 installation.

## Key Features

### 1. Authentication & Security
- User login and logout.
- Forgot password and password reset functionality.
- Change password functionality.
- Login throttling based on email and IP address.
- Inactive user account protection.
- Session-level account status verification.
- Secure password hashing.

### 2. Role-Based Access Control

The system supports seven user roles:

| Role | Access |
|---|---|
| Super Admin | Complete system administration |
| School Admin | School operations and management |
| Teacher | Assigned students and academic records |
| Student | Own academic information |
| Parent | Linked children's information |
| Accountant | Financial management (future milestone) |
| Librarian | Library management (future milestone) |

Role permissions are enforced through server-side middleware.

### 3. Academic Management
- Academic session management.
- Only one active academic session at a time.
- Class management.
- Section management.
- Class teacher assignment.
- Subject management.
- Teacher and subject assignments.
- Duplicate assignment prevention.

### 4. Student Management
- Student admission.
- Optional student login account creation.
- Student profile management.
- Guardian information management.
- Class and section enrollment.
- Student search and filtering.
- Student profile editing.
- Student archiving.
- Private student photo storage.
- Authorized photo access.
- Link and unlink guardians.

Student admission is processed inside a database transaction to maintain data consistency.

### 5. Parent Management
- Parent registration and management.
- Create, update, and view parent records.
- Optional parent portal login.
- Link multiple students to one parent.
- Unlink students from parents.
- Audit parent contact information changes.

### 6. Teacher Management
- Teacher registration.
- Teacher profile management.
- Login account creation.
- Teacher archiving.
- Automatic login deactivation when a teacher is archived.

### 7. Role-Based Portals
- Teachers can access only their assigned students.
- Parents can access only their linked children.
- Students can access only their own records.
- Student record access is enforced through `StudentPolicy`.

### 8. Audit Logging
The system maintains audit records for important administrative activities, including:

- Student admissions.
- Student profile updates.
- Student archiving.
- Parent and guardian linking.
- Academic assignments.
- Contact information changes.

**Security:** Passwords are never stored in audit logs.

---

## Technology Stack

| Technology | Version / Usage |
|---|---|
| PHP | 8.2+ |
| Laravel | 12.x |
| Database | SQLite / MySQL |
| Frontend | Bootstrap 5 |
| Authentication | Laravel-based custom authentication |
| Authorization | Middleware and Laravel Policies |
| Storage | Laravel Filesystem |
| Testing | PHPUnit / Laravel Feature Tests |

No additional frontend build step is required. Bootstrap 5 is loaded through a CDN.

## Installation & Setup

### Prerequisites

Make sure the following are installed:

- PHP 8.2 or higher.
- Composer.
- SQLite or MySQL.
- Required Laravel PHP extensions.

### Step 1: Create a Fresh Laravel 12 Project

```bash
composer create-project laravel/laravel school-management "^12.0"

cd school-management
```

### Step 2: Apply the Project Overlay

Copy all files and folders from the overlay package into the fresh Laravel project.

**Linux / macOS:**

```bash
cp -R /path/to/sms-overlay/. .
```

**Windows:**

Copy the overlay package contents into the Laravel project directory and replace existing files when prompted.

> Important: The overlay overwrites selected Laravel skeleton files. Review the affected files if you have made custom changes to your Laravel installation.

### Step 3: Configure Environment

The default configuration uses SQLite.

For MySQL, update your `.env` file:

```env
APP_NAME="School Management System"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=school_management
DB_USERNAME=root
DB_PASSWORD=
```

Create the MySQL database before running migrations.

### Step 4: Generate Application Key

```bash
php artisan key:generate
```

### Step 5: Run Migrations and Seeders

```bash
php artisan migrate --seed
```

Demo records are seeded only when `APP_ENV=local`.

### Step 6: Start the Development Server

```bash
php artisan serve
```

Open:

http://127.0.0.1:8000

---

## Demo Login Credentials

Use the following credentials for local development:

| Account | Email | Password |
|---|---|---|
| Super Admin | admin@school.test | password |
| Demo Teacher | teacher@school.test | password |

**Important Security Notes:**
- Change the default Super Admin password immediately after the first login.
- The demo teacher account is available only in the local environment.
- Never use demo credentials in production.

## Password Reset Configuration

By default, password reset emails use Laravel's log mail driver.

```env
MAIL_MAILER=log
```

Until a real mail provider is configured, password reset links will be written to:

```text
storage/logs/laravel.log
```

## Project Structure

Important application directories:

```text
school-management/
│
├── app/
│   ├── Models/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Middleware/
│   ├── Policies/
│   └── Providers/
│
├── database/
│   ├── migrations/
│   ├── factories/
│   └── seeders/
│
├── routes/
│   └── web.php
│
├── resources/
│   └── views/
│
├── storage/
│
├── tests/
│   └── Feature/
│
├── bootstrap/
│   └── app.php
│
└── README.md
```

## Architecture & Design Decisions

### Server-Side Authorization

All important permissions are enforced on the server using:

- Role-based route middleware.
- Laravel authorization policies.
- StudentPolicy for student record-level access.

Hiding menu items is only a UI convenience and is not considered security.

### Soft Archiving Instead of Deletion

People records are not hard-deleted.

- Students are archived using `status=inactive`.
- Teachers are archived using `status=inactive`.
- Archived accounts cannot log in.

Academic master records cannot be deleted while they are being used by other records.

### Database Transactions

Student admission uses database transactions to ensure related records are created consistently.

### Single-School Architecture

The current implementation is designed for a single school.

There are no `school_id` columns in the database.

Multi-school support can be introduced later by adding a `schools` table, school references across relevant tables, and appropriate unique indexes.

---

## Testing

Run the Laravel test suite:

```bash
php artisan test
```

The feature tests cover:

- Authentication.
- Role-based access.
- Student record-level authorization.
- Student admission rules.
- Academic management.

> **Testing Disclaimer:** The code has been statically reviewed but has not yet been executed in the original authoring environment. Runtime verification is pending. Run the test suite before using this project in any production environment.

## Current Development Milestones

| Milestone | Module | Status |
|---|---|---|
| M1 | Authentication & Security | Implemented |
| M2 | Roles & Permissions | Implemented |
| M3 | Academic Management | Implemented |
| M4 | Students, Parents & Teachers | Implemented |
| M5 | Attendance Management | Planned |
| M6 | Fees & Receipts | Planned |
| M7 | Examinations & Report Cards | Planned |
| M8 | Timetable, Homework, Library, Transport & Notices | Planned |
| M9 | Security Hardening & Deployment | Planned |

### Upcoming Improvements

- Student promotion workflow.
- PDF exports.
- Excel exports.
- Email verification.
- Attendance management.
- Fee collection and receipt generation.
- Examination management.
- Report card generation.
- Timetable management.
- Homework management.
- Library management.
- Transport management.
- School notices and announcements.

## Important Files Modified by the Overlay

The following existing Laravel files are overwritten:

```text
bootstrap/app.php
routes/web.php
app/Models/User.php
app/Providers/AppServiceProvider.php
database/factories/UserFactory.php
database/seeders/DatabaseSeeder.php
tests/Feature/ExampleTest.php
```

Additional controllers, models, migrations, policies, middleware, views, and tests are provided by the overlay.

## Security Considerations

Before deploying to production:

1. Change all default passwords.
2. Set `APP_DEBUG=false`.
3. Configure production database credentials.
4. Configure a real email provider.
5. Configure private file storage correctly.
6. Review authorization policies and middleware.
7. Run the complete test suite.
8. Verify backups and database recovery procedures.
9. Use HTTPS.
10. Review file and directory permissions.

## Contributing

Contributions, bug reports, and feature suggestions are welcome.

For major changes, please open an issue first to discuss what you would like to change.

## License

This project is currently under development. Add an appropriate open-source license before distributing or publishing it for external use.

---

**Built with Laravel 12**

A modular foundation for modern school administration.
