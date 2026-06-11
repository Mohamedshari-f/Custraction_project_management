<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Database;

class BudgetService
{
    private static array $categoryMap = [
        'material_purchase' => 'materials',
        'fuel' => 'miscellaneous',
        'transportation' => 'miscellaneous',
        'equipment_rental' => 'equipment',
        'salaries' => 'labor',
        'utilities' => 'miscellaneous',
        'other' => 'miscellaneous',
    ];

    public static function updateFromExpense(int $projectId, string $expenseCategory, float $amount, bool $reverse = false): void
    {
        $budgetCategory = self::$categoryMap[$expenseCategory] ?? 'miscellaneous';
        $adjustment = $reverse ? -$amount : $amount;

        Database::query(
            'UPDATE budgets SET spent_amount = spent_amount + ?
             WHERE project_id = ? AND category = ?',
            [$adjustment, $projectId, $budgetCategory]
        );
    }

    public static function getProjectSummary(int $projectId): array
    {
        $budgets = Database::fetchAll(
            'SELECT * FROM budgets WHERE project_id = ? ORDER BY category',
            [$projectId]
        );

        $totalAllocated = 0;
        $totalSpent = 0;
        foreach ($budgets as &$budget) {
            $budget['remaining'] = $budget['allocated_amount'] - $budget['spent_amount'];
            $budget['utilization'] = $budget['allocated_amount'] > 0
                ? round(($budget['spent_amount'] / $budget['allocated_amount']) * 100, 2)
                : 0;
            $totalAllocated += $budget['allocated_amount'];
            $totalSpent += $budget['spent_amount'];
        }

        return [
            'categories' => $budgets,
            'total_allocated' => $totalAllocated,
            'total_spent' => $totalSpent,
            'total_remaining' => $totalAllocated - $totalSpent,
            'overall_utilization' => $totalAllocated > 0
                ? round(($totalSpent / $totalAllocated) * 100, 2)
                : 0,
        ];
    }

    public static function allocateBudget(int $projectId, string $category, float $amount): void
    {
        $existing = Database::fetch(
            'SELECT id FROM budgets WHERE project_id = ? AND category = ?',
            [$projectId, $category]
        );

        if ($existing) {
            Database::update('budgets', [
                'allocated_amount' => $amount,
            ], 'id = ?', [$existing['id']]);
        } else {
            Database::insert('budgets', [
                'project_id' => $projectId,
                'category' => $category,
                'allocated_amount' => $amount,
                'spent_amount' => 0,
            ]);
        }
    }

    public static function adjustBudget(int $budgetId, string $type, float $amount, string $reason, int $userId): void
    {
        $budget = Database::fetch('SELECT * FROM budgets WHERE id = ?', [$budgetId]);
        if (!$budget) {
            return;
        }

        $adjustment = $type === 'increase' ? $amount : -$amount;
        Database::update('budgets', [
            'allocated_amount' => $budget['allocated_amount'] + $adjustment,
        ], 'id = ?', [$budgetId]);

        Database::insert('budget_adjustments', [
            'budget_id' => $budgetId,
            'adjustment_type' => $type,
            'amount' => $amount,
            'reason' => $reason,
            'adjusted_by' => $userId,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }
}
