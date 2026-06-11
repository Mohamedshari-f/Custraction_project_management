# Construction Project Management ERP

Enterprise-level construction project management system built with **PHP 8**, **MySQL**, **Bootstrap 5**, **JavaScript/AJAX**, and **Chart.js**.

## Quick Start

1. Copy `.env.example` to `.env` and configure database settings
2. Run `php composer.phar install` (or `composer install`)
3. Import `database/schema.sql` and `database/seeds.sql`
4. Open `http://localhost/constraction/public`

**Default login:** `admin@construction.com` / `Admin@123`

See [INSTALLATION.md](INSTALLATION.md) for full setup instructions.

## Architecture

- **MVC Pattern** — Controllers, Models, Views separation
- **RBAC** — 5 roles with granular permissions
- **PDO** — Prepared statements for SQL injection protection
- **CSRF** — Token validation on all POST requests
- **Audit Logs** — Complete activity tracking

## Modules

| Module | Features |
|--------|----------|
| Authentication | Login, logout, forgot/reset password, profile, role management |
| Dashboard | Stats, Chart.js charts, recent activities, notifications |
| Projects | CRUD, milestones, timeline, documents, progress |
| Budgets | Allocation, adjustments, auto-consumption from expenses |
| Inventory | Stock in/out, transfers, history, valuation, barcode |
| Material Requests | Engineer → PM → Store Manager workflow |
| Workers | CRUD, profiles, employment history |
| Attendance | Daily entry, history, monthly reports |
| Payroll | Monthly generation, payslips, PDF/Excel export |
| Expenses | CRUD with receipts, auto budget updates |
| Contractors | CRUD, payments, progress tracking |
| Daily Reports | Site reports with photos, PDF export |
| Progress | Phase tracking, timeline, milestone integration |
| Documents | Upload, version control, search, download |
| Notifications | Low stock, budget, delay, payroll, contract alerts |
| Reports | Financial, inventory, worker, project reports |
| AI Insights | Budget analysis, material forecast, delay prediction |

## Tech Stack

- PHP 8.0+ (OOP)
- MySQL 8.0+
- Bootstrap 5.3
- Chart.js
- DataTables
- DomPDF (PDF export)
- PhpSpreadsheet (Excel export)

## License

Proprietary — Construction ERP System v1.0.0
