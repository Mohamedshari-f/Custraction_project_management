<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

class ExpenseModel extends Model
{
    protected string $table = 'expenses';

    public function getByProject(int $projectId): array
    {
        return Database::fetchAll(
            "SELECT e.*, u.name AS recorded_by_name
             FROM {$this->table} e
             LEFT JOIN users u ON e.recorded_by = u.id
             WHERE e.project_id = ?
             ORDER BY e.expense_date DESC",
            [$projectId]
        );
    }

    public function getMonthlyTotals(int $year, ?int $projectId = null): array
    {
        $params = [$year];
        $projectFilter = '';

        if ($projectId !== null) {
            $projectFilter = ' AND project_id = ?';
            $params[] = $projectId;
        }

        return Database::fetchAll(
            "SELECT
                MONTH(expense_date) AS month,
                category,
                COALESCE(SUM(amount), 0) AS total_amount,
                COUNT(*) AS expense_count
             FROM {$this->table}
             WHERE YEAR(expense_date) = ?
               {$projectFilter}
             GROUP BY MONTH(expense_date), category
             ORDER BY month ASC, category ASC",
            $params
        );
    }

    public function getProjectTotal(int $projectId): float
    {
        $result = Database::fetch(
            "SELECT COALESCE(SUM(amount), 0) AS total
             FROM {$this->table}
             WHERE project_id = ?",
            [$projectId]
        );

        return (float) ($result['total'] ?? 0);
    }

    public function getByDateRange(string $startDate, string $endDate, ?int $projectId = null): array
    {
        $params = [$startDate, $endDate];
        $projectFilter = '';

        if ($projectId !== null) {
            $projectFilter = ' AND e.project_id = ?';
            $params[] = $projectId;
        }

        return Database::fetchAll(
            "SELECT e.*, p.project_name, u.name AS recorded_by_name
             FROM {$this->table} e
             JOIN projects p ON e.project_id = p.id
             LEFT JOIN users u ON e.recorded_by = u.id
             WHERE e.expense_date BETWEEN ? AND ?
               {$projectFilter}
             ORDER BY e.expense_date DESC",
            $params
        );
    }
}
