# Construction Project Management ERP — Installation Guide

## System Requirements

| Requirement | Minimum |
|-------------|---------|
| PHP | 8.0 or higher |
| MySQL | 5.7+ / MariaDB 10.3+ |
| Web Server | Apache (with mod_rewrite) or Nginx |
| Composer | 2.x |
| Extensions | PDO, pdo_mysql, mbstring, json, fileinfo, gd |

## Quick Start (XAMPP on Windows)

### 1. Clone / Copy Project

Place the project in your web root:

```
C:\xampp\htdocs\constraction\
```

### 2. Install PHP Dependencies

Open terminal in the project folder:

```bash
cd C:\xampp\htdocs\constraction
C:\xampp\php\php.exe C:\xampp\php\composer.phar install
```

Or if Composer is globally installed:

```bash
composer install
```

### 3. Environment Configuration

Copy the example environment file:

```bash
copy .env.example .env
```

Edit `.env` with your settings:

```env
APP_URL=http://localhost/constraction/public
APP_DEBUG=true

DB_HOST=localhost
DB_PORT=3306
DB_NAME=construction_erp
DB_USER=root
DB_PASS=
```

### 4. Create Database

**Option A — phpMyAdmin:**
1. Open http://localhost/phpmyadmin
2. Import `database/schema.sql`
3. Import `database/seeds.sql`

**Option B — MySQL CLI:**

```bash
C:\xampp\mysql\bin\mysql.exe -u root -p < database/schema.sql
C:\xampp\mysql\bin\mysql.exe -u root -p < database/seeds.sql
```

### 5. Configure Apache

Ensure `mod_rewrite` is enabled in `C:\xampp\apache\conf\httpd.conf`:

```apache
LoadModule rewrite_module modules/mod_rewrite.so
```

Set `AllowOverride All` for htdocs:

```apache
<Directory "C:/xampp/htdocs">
    AllowOverride All
    Require all granted
</Directory>
```

Restart Apache from the XAMPP Control Panel.

### 6. Set Upload Permissions

Ensure upload directories are writable:

```
public/uploads/documents/
public/uploads/receipts/
public/uploads/reports/
public/uploads/avatars/
storage/logs/
```

### 7. Access the Application

Open in your browser:

```
http://localhost/constraction/public
```

## Default Login Credentials

| Role | Email | Password |
|------|-------|----------|
| Super Admin | admin@construction.com | Admin@123 |
| Project Manager | manager@construction.com | Admin@123 |
| Site Engineer | engineer@construction.com | Admin@123 |
| Store Manager | store@construction.com | Admin@123 |
| Accountant | accountant@construction.com | Admin@123 |

**Change all default passwords immediately in production.**

## Folder Structure

```
constraction/
├── app/
│   ├── Controllers/     # Request handlers (MVC)
│   ├── Core/            # Framework core (Router, Auth, DB)
│   ├── Helpers/         # Global helper functions
│   ├── Middleware/      # Auth & permission middleware
│   ├── Models/          # Data access layer
│   ├── Services/      # Business logic (Budget, Inventory, AI)
│   └── Views/           # PHP templates
├── config/              # Application & database config
├── database/
│   ├── schema.sql       # Full database schema
│   ├── seeds.sql        # Default roles, users, sample data
│   └── ER_DIAGRAM.md    # Entity relationship diagram
├── public/
│   ├── index.php        # Application entry point
│   ├── assets/          # CSS, JS, images
│   └── uploads/         # User-uploaded files
├── routes/
│   └── web.php          # URL routing definitions
├── storage/             # Logs and cache
├── vendor/              # Composer dependencies
├── .env                 # Environment variables (create from .env.example)
├── composer.json
└── INSTALLATION.md
```

## Security Checklist (Production)

- [ ] Set `APP_DEBUG=false` in `.env`
- [ ] Use strong unique passwords for all users
- [ ] Use HTTPS (SSL certificate)
- [ ] Restrict database user privileges
- [ ] Move `.env` outside public web root if possible
- [ ] Enable regular database backups
- [ ] Review file upload size limits in `config/app.php`

## Features Overview

- **Authentication:** Login, logout, forgot/reset password, profile, session security
- **RBAC:** 5 roles with granular permissions
- **Dashboard:** Real-time stats, Chart.js charts, recent activities
- **Modules:** Projects, Budgets, Inventory, Material Requests, Workers, Attendance, Payroll, Expenses, Contractors, Daily Reports, Progress, Documents
- **Notifications:** Low stock, budget warnings, project delays, contract expiry
- **Reports:** PDF and Excel export via DomPDF and PhpSpreadsheet
- **AI Insights:** Budget analysis, material forecast, delay prediction, weekly reports

## Troubleshooting

### 404 on all pages
- Verify Apache `mod_rewrite` is enabled
- Check `.htaccess` exists in `public/`
- Confirm `APP_URL` matches your actual URL

### Database connection failed
- Verify MySQL is running in XAMPP
- Check `.env` database credentials
- Ensure `construction_erp` database was created

### Composer install fails
- Ensure PHP 8+ is in PATH or use full path to `php.exe`
- Run: `C:\xampp\php\php.exe -v` to verify version

### PDF/Excel export errors
- Run `composer install` to install dompdf and phpspreadsheet
- Check `public/uploads/reports/` is writable

## Support

For database schema details, see `database/ER_DIAGRAM.md`.

For API/chart data endpoint: `GET /api/dashboard/stats` (authenticated).

For notification badge polling: `GET /api/notifications/unread-count` (authenticated).
