<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use App\Models\ExpenseModel;
use App\Models\InventoryModel;
use App\Models\MaterialRequestModel;
use App\Models\ProjectModel;
use App\Services\InventoryService;

class DashboardController extends Controller
{
    private ProjectModel $projects;
    private ExpenseModel $expenses;
    private MaterialRequestModel $materialRequests;
    private InventoryModel $inventory;

    public function __construct()
    {
        $this->projects = new ProjectModel();
        $this->expenses = new ExpenseModel();
        $this->materialRequests = new MaterialRequestModel();
        $this->inventory = new InventoryModel();
    }

    public function index(): void
    {
        $this->requirePermission('dashboard.view');

        $stats = [
            'total_projects' => $this->projects->count(),
            'active_projects' => $this->projects->count("status = 'active'"),
            'completed_projects' => $this->projects->count("status = 'completed'"),
            'delayed_projects' => count($this->projects->getDelayed()),
            'total_budget' => (float) (Database::fetch('SELECT COALESCE(SUM(budget), 0) AS total FROM projects WHERE status IN ("active","planning")')['total'] ?? 0),
            'total_workers' => (int) (Database::fetch('SELECT COUNT(*) AS cnt FROM workers WHERE is_active = 1')['cnt'] ?? 0),
            'pending_requests' => $this->materialRequests->count("status = 'pending'"),
            'low_stock_items' => count($this->inventory->getLowStock()),
            'inventory_value' => InventoryService::getTotalValuation(),
            'total_expenses' => (float) (Database::fetch('SELECT COALESCE(SUM(amount), 0) AS total FROM expenses')['total'] ?? 0),
        ];

        $recentProjects = Database::fetchAll(
            'SELECT * FROM projects ORDER BY updated_at DESC LIMIT 5'
        );
        $recentExpenses = Database::fetchAll(
            'SELECT e.*, p.project_name FROM expenses e
             JOIN projects p ON e.project_id = p.id
             ORDER BY e.created_at DESC LIMIT 5'
        );
        $pendingRequests = $this->materialRequests->getPending();

        $this->view('dashboard/index', [
            'stats' => $stats,
            'recentProjects' => $recentProjects,
            'recentExpenses' => $recentExpenses,
            'pendingRequests' => array_slice($pendingRequests, 0, 5),
        ]);
    }

    public function apiStats(): void
    {
        $this->requirePermission('dashboard.view');

        $monthlyExpenses = Database::fetchAll(
            'SELECT DATE_FORMAT(expense_date, "%Y-%m") AS month, COALESCE(SUM(amount), 0) AS total
             FROM expenses
             WHERE expense_date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
             GROUP BY DATE_FORMAT(expense_date, "%Y-%m")
             ORDER BY month ASC'
        );

        $projectStatus = Database::fetchAll(
            'SELECT status, COUNT(*) AS count FROM projects GROUP BY status'
        );

        $budgetUtilization = Database::fetchAll(
            'SELECT p.project_name,
                    COALESCE(SUM(b.allocated_amount), 0) AS allocated,
                    COALESCE(SUM(b.spent_amount), 0) AS spent
             FROM projects p
             LEFT JOIN budgets b ON p.id = b.project_id
             WHERE p.status = "active"
             GROUP BY p.id, p.project_name
             ORDER BY p.project_name'
        );

        $attendanceTrend = Database::fetchAll(
            'SELECT attendance_date AS date,
                    SUM(CASE WHEN status = "present" THEN 1 ELSE 0 END) AS present,
                    SUM(CASE WHEN status = "absent" THEN 1 ELSE 0 END) AS absent
             FROM attendance
             WHERE attendance_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
             GROUP BY attendance_date
             ORDER BY attendance_date ASC'
        );

        $this->json([
            'monthly_expenses' => $monthlyExpenses,
            'project_status' => $projectStatus,
            'budget_utilization' => $budgetUtilization,
            'attendance_trend' => $attendanceTrend,
        ]);
    }
}
