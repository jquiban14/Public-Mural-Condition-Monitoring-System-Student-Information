# Public Mural Condition Monitoring System

## Student Information

- **Student Name:** Junemard Quiban
- **Course/Program:** Bachelor of Science in Information Technology (BSIT)
- **University:** University of Mindanao
- **Subject:** IT9/L
- **Instructor:** Prof.  Glen Oliva
- **Academic Year:** 2026–2027

---

## 1. Project Overview

The **Public Mural Condition Monitoring System** is a Laravel-based web application designed to help a city arts office monitor and manage the condition of public murals.

The system allows administrators to record mural inspections, monitor changes in artwork conditions over time, manage inspection records, and generate reports identifying murals that require follow-up attention.

Each inspection is stored as a separate database record, allowing the same mural to be inspected multiple times on different dates.

The system follows the Model-View-Controller (MVC) architecture using Laravel.

## 2. System Objectives

- Provide secure administrator authentication.
- Manage public mural inspection records.
- Maintain inspection history for each mural.
- Automatically calculate follow-up priority.
- Generate inspection reports using different filters.
- Export filtered inspection reports into PDF and Excel formats.

## 3. Features and Functionalities

### 3.1 Administrator Authentication
- Administrator login using email and password.
- Login credential validation.
- Error messages for unsuccessful login attempts.
- Protected inspection and report routes.
- Secure administrator logout.
- Session regeneration after successful authentication.

### 3.2 Mural Inspection Management

Administrators can:

- Add new mural inspections.
- View all inspection records.
- View individual inspection details.
- Edit existing inspection records.
- Delete inspection records with confirmation.

Each inspection contains:

| Field | Description |
|---|---|
| Mural Code | Unique mural identifier used to group inspection history |
| Mural Name | Name of the public artwork |
| Site Type | Park, School, Public Market, or Community Center |
| Inspection Date | Date when the mural was inspected |
| Condition | Good, Faded, Peeling, or Damaged |
| Affected Area (%) | Percentage of the mural affected |
| Inspection Notes | Description of the observed condition |
| Follow-up Priority | Automatically calculated priority |

### 3.3 Automatic Follow-up Priority

The system automatically calculates the follow-up priority on the server whenever an inspection is created or updated.

| Priority | Rule |
|---|---|
| Urgent | Condition is Damaged OR affected area is 50% or higher |
| Scheduled | Condition is Peeling OR affected area is 20% or higher |
| Routine | All remaining inspections |

The rules are evaluated in order, and the first matching rule is applied.

### 3.4 Inspection Reports

The system provides four report types:

1. **Inspection Register** – Displays all inspection records, newest inspection dates first.
2. **Urgent Follow-up Report** – Displays inspections with Urgent priority.
3. **Inspections by Site Type** – Displays inspections belonging to a selected site type.
4. **Mural Inspection History** – Displays all inspection records for a selected mural code.

### 3.5 Report Filtering

Administrators can combine the following filters:

- Site Type
- Follow-up Priority
- Mural Code

Additional report features include:

- Apply Filters
- Reset Filters
- Empty-result notification
- Newest-first sorting

### 3.6 PDF and Excel Export

The system supports:

- PDF report generation.
- Excel (.xlsx) report generation.
- Exporting the currently filtered inspection records.
- Consistent report data between the screen, PDF, and Excel exports.

Both exports include the required inspection information.

---

## 4. Technologies Used

| Technology | Purpose |
|---|---|
| Laravel 13 | Backend framework |
| PHP 8.5 | Server-side programming |
| MySQL | Database management |
| XAMPP | Local development environment |
| Bootstrap 5 | User interface and responsive design |
| Blade | Laravel templating engine |
| HTML5 | Web page structure |
| CSS3 | Styling |
| JavaScript | Frontend interactions |
| Composer | PHP dependency management |
| Node.js and npm | Frontend asset management |
| barryvdh/laravel-dompdf | PDF generation |
| maatwebsite/excel | Excel export |
| Git and GitHub | Version control and source code hosting |

---

## 5. System Requirements

Before installing the project, make sure the following are available:

- PHP 8.5 or compatible Laravel-supported PHP version
- Composer
- MySQL or MariaDB
- XAMPP
- Node.js and npm
- Visual Studio Code (recommended)
- Git

---

## 6. Installation and Setup

Follow these instructions to run the project on your local computer.

### Step 1: Clone the Repository

Open your terminal and navigate to your Laravel projects directory.

```bash
git clone YOUR_GITHUB_REPOSITORY_URL
```

Navigate to the project directory:

```bash
cd public-mural-monitoring
```

### Step 2: Install PHP Dependencies

```bash
composer install
```

### Step 3: Install Frontend Dependencies

```bash
npm install
```

Build the frontend assets:

```bash
npm run build
```

### Step 4: Configure the Environment File

Create your local environment file by copying `.env.example`.

For Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

Generate the Laravel application key:

```bash
php artisan key:generate
```

### Step 5: Create the Database

Start Apache and MySQL using XAMPP.

Open phpMyAdmin:

http://localhost/phpmyadmin

Create a database named:

```text
public_mural_db
```

Recommended collation:

```text
utf8mb4_unicode_ci
```

### Step 6: Configure Database Credentials

Open the `.env` file and configure the database connection:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=public_mural_db
DB_USERNAME=root
DB_PASSWORD=
```

For a default XAMPP installation, the MySQL root password is usually empty.

Configure the administrator account:

```env
ADMIN_NAME="Mural Administrator"
ADMIN_EMAIL=admin@mural.test
ADMIN_PASSWORD="CHANGE_TO_A_PRIVATE_PASSWORD"
```

Use your own secure password.

### Step 7: Clear Configuration Cache

```bash
php artisan config:clear
php artisan optimize:clear
```

### Step 8: Run Database Migrations

```bash
php artisan migrate
```

This creates the required database tables, including the `mural_inspections` table.

### Step 9: Run Database Seeders

```bash
php artisan db:seed
```

The seeders create:

- Administrator account.
- Demonstration mural inspection records.

The demonstration data includes multiple site types, all three follow-up priorities, and multiple inspection dates for the same mural.

### Step 10: Start the Application

Run the Laravel development server:

```bash
php artisan serve
```

Open the application in your browser:

http://127.0.0.1:8000

---

## 7. Administrator Login

Access the administrator login page:

http://127.0.0.1:8000/login

The dedicated administrator account is configured using the `ADMIN_EMAIL` and `ADMIN_PASSWORD` environment variables.

**Administrator credentials for submission should be provided separately through the instructor's private submission field. Do not publish production passwords in this repository.**

---

## 8. Database Structure

### Users Table

Stores administrator account information.

### Mural Inspections Table

Stores individual mural inspection records.

| Column | Data Type |
|---|---|
| id | BIGINT, Primary Key |
| user_id | BIGINT, Foreign Key |
| mural_code | VARCHAR |
| mural_name | VARCHAR |
| site_type | VARCHAR |
| inspection_date | DATE |
| condition | VARCHAR |
| affected_area_percent | UNSIGNED TINYINT |
| inspection_notes | TEXT |
| follow_up_priority | VARCHAR |
| created_at | TIMESTAMP |
| updated_at | TIMESTAMP |

**Database Constraints:**

- `user_id` references `users.id`.
- `mural_code` and `inspection_date` have a composite unique constraint.
- One administrator can have multiple inspection records.
- Each inspection belongs to one administrator.

---

## 9. Application Routes

| Method | Route | Description |
|---|---|---|
| GET | /login | Administrator login page |
| POST | /login | Authenticate administrator |
| POST | /logout | Logout |
| GET | /dashboard | Administrator dashboard |
| GET | /inspections | Inspection register |
| GET | /inspections/create | Add inspection form |
| POST | /inspections | Save inspection |
| GET | /inspections/{inspection} | View inspection |
| GET | /inspections/{inspection}/edit | Edit inspection form |
| PUT/PATCH | /inspections/{inspection} | Update inspection |
| DELETE | /inspections/{inspection} | Delete inspection |
| GET | /reports | Inspection reports |
| GET | /reports/export/pdf | Export PDF |
| GET | /reports/export/excel | Export Excel |

Inspection management, reporting, and export routes are protected by authentication middleware.

---

## 10. Project Folder Structure

```text
public-mural-monitoring/
│
├── app/
│   ├── Exports/
│   │   └── MuralInspectionExport.php
│   │
│   ├── Http/
│   │   └── Controllers/
│   │       ├── AuthController.php
│   │       ├── MuralInspectionController.php
│   │       └── ReportController.php
│   │
│   └── Models/
│       ├── User.php
│       └── MuralInspection.php
│
├── database/
│   ├── migrations/
│   └── seeders/
│       ├── AdminUserSeeder.php
│       ├── MuralInspectionSeeder.php
│       └── DatabaseSeeder.php
│
├── resources/
│   └── views/
│       ├── auth/
│       │   └── login.blade.php
│       ├── layouts/
│       │   └── app.blade.php
│       ├── inspections/
│       │   ├── index.blade.php
│       │   ├── create.blade.php
│       │   ├── show.blade.php
│       │   └── edit.blade.php
│       ├── reports/
│       │   ├── index.blade.php
│       │   └── pdf.blade.php
│       └── dashboard.blade.php
│
├── routes/
│   └── web.php
│
├── screenshots/
├── exports/
├── .env.example
├── .gitignore
├── composer.json
├── composer.lock
├── package.json
├── package-lock.json
└── README.md
```

---

## 11. Screenshots and Supporting Files

The submission includes screenshots demonstrating the system's functionality.

### Screenshots

Place the screenshots in the `screenshots/` directory.

Required screenshots:

1. Administrator Login Page
2. Inspection List
3. Add Inspection Page
4. Inspection Details Page
5. Edit Inspection Page
6. Inspection Reports with at least two applied filters

### Generated Reports

Place the exported reports in the `exports/` directory.

Required files:

- `mural-inspection-report.pdf`
- `mural-inspection-report.xlsx`

The PDF and Excel files should contain the same records as the filtered report displayed on screen.

---

## 12. Security and Validation

The system implements:

- Authentication middleware.
- CSRF protection on forms.
- Password hashing.
- Session regeneration after login.
- Secure session invalidation during logout.
- Server-side field validation.
- Allowed-value validation for site types and conditions.
- Inspection date validation.
- Duplicate inspection prevention.
- Server-side priority calculation.
- Server-side administrator ID assignment.

---

## 13. GitHub Repository

The project source code is hosted on GitHub.

**Repository:** YOUR_GITHUB_REPOSITORY_URL

The repository excludes environment-specific and generated dependency directories, including:

- `vendor/`
- `node_modules/`
- `.env`

The `.env.example` file is included to provide the required environment configuration template.

---

## 14. Application URL

**Local Development URL:**

http://127.0.0.1:8000

**Deployed Application URL:**

[Insert your deployed application URL when available.]

---

## 15. Conclusion

The Public Mural Condition Monitoring System provides a centralized way to record, manage, and monitor public mural inspections.

Through Laravel MVC architecture, database relationships, server-side validation, automatic priority calculation, report filtering, and PDF and Excel exports, the application helps administrators track mural conditions and identify inspections requiring follow-up attention.

The system also preserves historical inspection records, allowing administrators to review how the condition of public murals changes over time.

---

**Project:** Public Mural Condition Monitoring System  
**Framework:** Laravel 13  
**Database:** MySQL  
**Architecture:** Model-View-Controller (MVC)