<?php

declare(strict_types=1);

/** @var App\Core\Router $router */

// Guest routes
$router->get('/', ['AuthController', 'showLogin'], ['GuestMiddleware']);
$router->get('/login', ['AuthController', 'showLogin'], ['GuestMiddleware']);
$router->post('/login', ['AuthController', 'login'], ['GuestMiddleware']);
$router->get('/logout', ['AuthController', 'logout']);
$router->get('/forgot-password', ['AuthController', 'forgotPassword'], ['GuestMiddleware']);
$router->post('/forgot-password', ['AuthController', 'forgotPassword'], ['GuestMiddleware']);
$router->get('/reset-password/{token}', ['AuthController', 'resetPassword'], ['GuestMiddleware']);
$router->post('/reset-password/{token}', ['AuthController', 'resetPassword'], ['GuestMiddleware']);

// Authenticated routes
$auth = ['AuthMiddleware'];

// Dashboard
$router->get('/dashboard', ['DashboardController', 'index'], $auth);
$router->get('/api/dashboard/stats', ['DashboardController', 'apiStats'], $auth);

// Profile
$router->get('/profile', ['ProfileController', 'show'], $auth);
$router->post('/profile', ['ProfileController', 'update'], $auth);
$router->post('/profile/change-password', ['ProfileController', 'changePassword'], $auth);

// Users & Roles
$router->get('/users', ['UserController', 'index'], $auth);
$router->get('/users/create', ['UserController', 'create'], $auth);
$router->post('/users', ['UserController', 'store'], $auth);
$router->get('/users/{id}/edit', ['UserController', 'edit'], $auth);
$router->post('/users/{id}', ['UserController', 'update'], $auth);
$router->post('/users/{id}/delete', ['UserController', 'delete'], $auth);

$router->get('/roles', ['RoleController', 'index'], $auth);
$router->get('/roles/{id}/edit', ['RoleController', 'edit'], $auth);
$router->post('/roles/{id}', ['RoleController', 'update'], $auth);

// Projects
$router->get('/projects', ['ProjectController', 'index'], $auth);
$router->get('/projects/create', ['ProjectController', 'create'], $auth);
$router->post('/projects', ['ProjectController', 'store'], $auth);
$router->get('/projects/{id}', ['ProjectController', 'show'], $auth);
$router->get('/projects/{id}/edit', ['ProjectController', 'edit'], $auth);
$router->post('/projects/{id}', ['ProjectController', 'update'], $auth);
$router->post('/projects/{id}/delete', ['ProjectController', 'delete'], $auth);

// Budgets
$router->get('/budgets', ['BudgetController', 'index'], $auth);
$router->get('/budgets/{projectId}', ['BudgetController', 'show'], $auth);
$router->post('/budgets/allocate', ['BudgetController', 'allocate'], $auth);
$router->post('/budgets/adjust', ['BudgetController', 'adjust'], $auth);

// Inventory
$router->get('/inventory', ['InventoryController', 'index'], $auth);
$router->get('/inventory/materials/create', ['InventoryController', 'createMaterial'], $auth);
$router->post('/inventory/materials', ['InventoryController', 'storeMaterial'], $auth);
$router->get('/inventory/materials/{id}/edit', ['InventoryController', 'editMaterial'], $auth);
$router->post('/inventory/materials/{id}', ['InventoryController', 'updateMaterial'], $auth);
$router->post('/inventory/materials/{id}/delete', ['InventoryController', 'deleteMaterial'], $auth);
$router->post('/inventory/stock-in', ['InventoryController', 'stockIn'], $auth);
$router->post('/inventory/stock-out', ['InventoryController', 'stockOut'], $auth);
$router->get('/inventory/history/{materialId}', ['InventoryController', 'history'], $auth);
$router->get('/inventory/valuation', ['InventoryController', 'valuation'], $auth);

// Material Requests
$router->get('/material-requests', ['MaterialRequestController', 'index'], $auth);
$router->get('/material-requests/create', ['MaterialRequestController', 'create'], $auth);
$router->post('/material-requests', ['MaterialRequestController', 'store'], $auth);
$router->get('/material-requests/{id}', ['MaterialRequestController', 'show'], $auth);
$router->post('/material-requests/{id}/approve', ['MaterialRequestController', 'approve'], $auth);
$router->post('/material-requests/{id}/reject', ['MaterialRequestController', 'reject'], $auth);
$router->post('/material-requests/{id}/issue', ['MaterialRequestController', 'issue'], $auth);

// Workers
$router->get('/workers', ['WorkerController', 'index'], $auth);
$router->get('/workers/create', ['WorkerController', 'create'], $auth);
$router->post('/workers', ['WorkerController', 'store'], $auth);
$router->get('/workers/{id}', ['WorkerController', 'show'], $auth);
$router->get('/workers/{id}/edit', ['WorkerController', 'edit'], $auth);
$router->post('/workers/{id}', ['WorkerController', 'update'], $auth);
$router->post('/workers/{id}/delete', ['WorkerController', 'delete'], $auth);

// Attendance
$router->get('/attendance', ['AttendanceController', 'index'], $auth);
$router->post('/attendance', ['AttendanceController', 'store'], $auth);
$router->get('/attendance/history/{workerId}', ['AttendanceController', 'history'], $auth);
$router->get('/attendance/monthly-report', ['AttendanceController', 'monthlyReport'], $auth);

// Payroll
$router->get('/payroll', ['PayrollController', 'index'], $auth);
$router->post('/payroll/generate', ['PayrollController', 'generate'], $auth);
$router->post('/payroll/{id}/process', ['PayrollController', 'process'], $auth);
$router->get('/payroll/{id}/payslip', ['PayrollController', 'payslip'], $auth);
$router->get('/payroll/export', ['PayrollController', 'export'], $auth);

// Expenses
$router->get('/expenses', ['ExpenseController', 'index'], $auth);
$router->get('/expenses/create', ['ExpenseController', 'create'], $auth);
$router->post('/expenses', ['ExpenseController', 'store'], $auth);
$router->get('/expenses/{id}/edit', ['ExpenseController', 'edit'], $auth);
$router->post('/expenses/{id}', ['ExpenseController', 'update'], $auth);
$router->post('/expenses/{id}/delete', ['ExpenseController', 'delete'], $auth);

// Contractors
$router->get('/contractors', ['ContractorController', 'index'], $auth);
$router->get('/contractors/create', ['ContractorController', 'create'], $auth);
$router->post('/contractors', ['ContractorController', 'store'], $auth);
$router->get('/contractors/{id}', ['ContractorController', 'show'], $auth);
$router->get('/contractors/{id}/edit', ['ContractorController', 'edit'], $auth);
$router->post('/contractors/{id}', ['ContractorController', 'update'], $auth);
$router->post('/contractors/{id}/delete', ['ContractorController', 'delete'], $auth);
$router->post('/contractors/{id}/payments', ['ContractorController', 'payments'], $auth);
$router->post('/contractors/{id}/progress', ['ContractorController', 'progress'], $auth);

// Daily Reports
$router->get('/daily-reports', ['DailyReportController', 'index'], $auth);
$router->get('/daily-reports/create', ['DailyReportController', 'create'], $auth);
$router->post('/daily-reports', ['DailyReportController', 'store'], $auth);
$router->get('/daily-reports/search', ['DailyReportController', 'search'], $auth);
$router->get('/daily-reports/{id}', ['DailyReportController', 'show'], $auth);
$router->get('/daily-reports/{id}/edit', ['DailyReportController', 'edit'], $auth);
$router->post('/daily-reports/{id}', ['DailyReportController', 'update'], $auth);
$router->post('/daily-reports/{id}/delete', ['DailyReportController', 'delete'], $auth);
$router->get('/daily-reports/{id}/pdf', ['DailyReportController', 'exportPdf'], $auth);

// Progress
$router->get('/progress', ['ProgressController', 'index'], $auth);
$router->post('/progress/update', ['ProgressController', 'update'], $auth);
$router->get('/progress/timeline/{projectId}', ['ProgressController', 'timeline'], $auth);

// Documents
$router->get('/documents', ['DocumentController', 'index'], $auth);
$router->get('/documents/upload', ['DocumentController', 'upload'], $auth);
$router->post('/documents', ['DocumentController', 'upload'], $auth);
$router->get('/documents/search', ['DocumentController', 'search'], $auth);
$router->get('/documents/{id}', ['DocumentController', 'show'], $auth);
$router->get('/documents/{id}/download', ['DocumentController', 'download'], $auth);
$router->post('/documents/{id}/version', ['DocumentController', 'version'], $auth);

// Notifications
$router->get('/notifications', ['NotificationController', 'index'], $auth);
$router->post('/notifications/{id}/read', ['NotificationController', 'markRead'], $auth);
$router->post('/notifications/read-all', ['NotificationController', 'markAllRead'], $auth);
$router->get('/api/notifications/unread-count', ['NotificationController', 'unreadCount'], $auth);

// Reports
$router->get('/reports', ['ReportController', 'index'], $auth);
$router->get('/reports/budget', ['ReportController', 'budget'], $auth);
$router->get('/reports/expense', ['ReportController', 'expense'], $auth);
$router->get('/reports/inventory', ['ReportController', 'inventory'], $auth);
$router->get('/reports/attendance', ['ReportController', 'attendance'], $auth);
$router->get('/reports/payroll', ['ReportController', 'payroll'], $auth);
$router->get('/reports/progress', ['ReportController', 'progress'], $auth);

// AI Features
$router->get('/ai', ['AIController', 'index'], $auth);
$router->get('/ai/budget-analysis/{projectId}', ['AIController', 'budgetAnalysis'], $auth);
$router->get('/ai/material-forecast/{materialId}', ['AIController', 'materialForecast'], $auth);
$router->get('/ai/delay-prediction/{projectId}', ['AIController', 'delayPrediction'], $auth);
$router->get('/ai/weekly-report/{projectId}', ['AIController', 'weeklyReport'], $auth);

// Audit Logs
$router->get('/audit-logs', ['AuditLogController', 'index'], $auth);
