<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use App\Models\AuditLogModel;
use App\Models\UserModel;

class AuditLogController extends Controller
{
    private AuditLogModel $auditLogs;
    private UserModel $users;

    public function __construct()
    {
        $this->auditLogs = new AuditLogModel();
        $this->users = new UserModel();
    }

    public function index(): void
    {
        $this->requirePermission('audit.view');

        $userId = !empty($_GET['user_id']) ? (int) $_GET['user_id'] : null;
        $module = trim($_GET['module'] ?? '');
        $action = trim($_GET['action'] ?? '');
        $startDate = $_GET['start_date'] ?? '';
        $endDate = $_GET['end_date'] ?? '';
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = 25;

        $conditions = ['1=1'];
        $params = [];

        if ($userId) {
            $conditions[] = 'al.user_id = ?';
            $params[] = $userId;
        }
        if ($module) {
            $conditions[] = 'al.module = ?';
            $params[] = $module;
        }
        if ($action) {
            $conditions[] = 'al.action = ?';
            $params[] = $action;
        }
        if ($startDate) {
            $conditions[] = 'DATE(al.created_at) >= ?';
            $params[] = $startDate;
        }
        if ($endDate) {
            $conditions[] = 'DATE(al.created_at) <= ?';
            $params[] = $endDate;
        }

        $where = implode(' AND ', $conditions);
        $offset = ($page - 1) * $perPage;

        $total = (int) (Database::fetch(
            "SELECT COUNT(*) AS cnt FROM audit_logs al WHERE {$where}",
            $params
        )['cnt'] ?? 0);

        $logs = Database::fetchAll(
            "SELECT al.*, u.name AS user_name, u.email AS user_email
             FROM audit_logs al
             LEFT JOIN users u ON al.user_id = u.id
             WHERE {$where}
             ORDER BY al.created_at DESC
             LIMIT {$perPage} OFFSET {$offset}",
            $params
        );

        $modules = Database::fetchAll(
            'SELECT DISTINCT module FROM audit_logs WHERE module IS NOT NULL ORDER BY module'
        );
        $actions = Database::fetchAll(
            'SELECT DISTINCT action FROM audit_logs ORDER BY action'
        );

        $this->view('audit/index', [
            'logs' => $logs,
            'users' => $this->users->getActive(),
            'modules' => array_column($modules, 'module'),
            'actions' => array_column($actions, 'action'),
            'filters' => [
                'user_id' => $userId,
                'module' => $module,
                'action' => $action,
                'start_date' => $startDate,
                'end_date' => $endDate,
            ],
            'pagination' => [
                'page' => $page,
                'per_page' => $perPage,
                'total' => $total,
                'total_pages' => (int) ceil($total / $perPage),
            ],
        ]);
    }
}
