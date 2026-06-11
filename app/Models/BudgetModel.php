<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

class BudgetModel extends Model
{
    protected string $table = 'budgets';

    public function getByProject(int $projectId): array
    {
        return Database::fetchAll(
            "SELECT * FROM {$this->table}
             WHERE project_id = ?
             ORDER BY category",
            [$projectId]
        );
    }

    public function getByProjectAndCategory(int $projectId, string $category): ?array
    {
        return Database::fetch(
            "SELECT * FROM {$this->table}
             WHERE project_id = ? AND category = ?",
            [$projectId, $category]
        );
    }

    public function getProjectSummary(int $projectId): array
    {
        $budgets = $this->getByProject($projectId);

        $totalAllocated = 0.0;
        $totalSpent = 0.0;

        foreach ($budgets as &$budget) {
            $allocated = (float) $budget['allocated_amount'];
            $spent = (float) $budget['spent_amount'];
            $budget['remaining'] = $allocated - $spent;
            $budget['utilization'] = $allocated > 0
                ? round(($spent / $allocated) * 100, 2)
                : 0.0;
            $totalAllocated += $allocated;
            $totalSpent += $spent;
        }

        return [
            'categories' => $budgets,
            'total_allocated' => $totalAllocated,
            'total_spent' => $totalSpent,
            'total_remaining' => $totalAllocated - $totalSpent,
            'overall_utilization' => $totalAllocated > 0
                ? round(($totalSpent / $totalAllocated) * 100, 2)
                : 0.0,
        ];
    }

    public function incrementSpent(int $projectId, string $category, float $amount): int
    {
        return Database::query(
            "UPDATE {$this->table}
             SET spent_amount = spent_amount + ?
             WHERE project_id = ? AND category = ?",
            [$amount, $projectId, $category]
        )->rowCount();
    }
}
