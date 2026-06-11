<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Database;

class NotificationService
{
    public static function create(?int $userId, string $type, string $title, string $message, ?string $link = null): void
    {
        Database::insert('notifications', [
            'user_id' => $userId,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'link' => $link,
            'is_read' => 0,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public static function notifyAll(string $type, string $title, string $message, ?string $link = null): void
    {
        self::create(null, $type, $title, $message, $link);
    }

    public static function getUnread(int $userId): array
    {
        return Database::fetchAll(
            'SELECT * FROM notifications
             WHERE (user_id = ? OR user_id IS NULL) AND is_read = 0
             ORDER BY created_at DESC LIMIT 20',
            [$userId]
        );
    }

    public static function getUnreadCount(int $userId): int
    {
        $result = Database::fetch(
            'SELECT COUNT(*) as cnt FROM notifications
             WHERE (user_id = ? OR user_id IS NULL) AND is_read = 0',
            [$userId]
        );
        return (int) ($result['cnt'] ?? 0);
    }

    public static function markAsRead(int $id, int $userId): void
    {
        Database::query(
            'UPDATE notifications SET is_read = 1
             WHERE id = ? AND (user_id = ? OR user_id IS NULL)',
            [$id, $userId]
        );
    }

    public static function markAllAsRead(int $userId): void
    {
        Database::query(
            'UPDATE notifications SET is_read = 1
             WHERE (user_id = ? OR user_id IS NULL) AND is_read = 0',
            [$userId]
        );
    }

    public static function checkLowStock(): void
    {
        $items = Database::fetchAll(
            'SELECT m.material_name, i.quantity, m.reorder_level
             FROM inventory i
             JOIN materials m ON i.material_id = m.id
             WHERE i.stock_status IN ("low_stock", "out_of_stock")'
        );
        foreach ($items as $item) {
            self::notifyAll(
                'low_stock',
                'Low Stock Alert',
                "{$item['material_name']} stock is low ({$item['quantity']} remaining, reorder at {$item['reorder_level']}).",
                base_url('inventory')
            );
        }
    }

    public static function checkBudgetWarnings(): void
    {
        $budgets = Database::fetchAll(
            'SELECT b.*, p.project_name,
                    (b.spent_amount / NULLIF(b.allocated_amount, 0) * 100) as utilization
             FROM budgets b
             JOIN projects p ON b.project_id = p.id
             WHERE b.allocated_amount > 0
             HAVING utilization >= 80'
        );
        foreach ($budgets as $budget) {
            self::notifyAll(
                'budget_warning',
                'Budget Warning',
                "{$budget['project_name']} {$budget['category']} budget is " . round($budget['utilization']) . "% utilized.",
                base_url('budgets?project_id=' . $budget['project_id'])
            );
        }
    }

    public static function checkDelayedProjects(): void
    {
        $projects = Database::fetchAll(
            'SELECT * FROM projects
             WHERE status = "active" AND end_date < CURDATE() AND progress_percentage < 100'
        );
        foreach ($projects as $project) {
            self::notifyAll(
                'project_delay',
                'Project Delay Alert',
                "{$project['project_name']} is past its end date with {$project['progress_percentage']}% progress.",
                base_url('projects/' . $project['id'])
            );
        }
    }

    public static function checkContractExpiry(): void
    {
        $contracts = Database::fetchAll(
            'SELECT * FROM contractors
             WHERE status = "active" AND end_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY)'
        );
        foreach ($contracts as $contract) {
            self::notifyAll(
                'contract_expiry',
                'Contract Expiry Alert',
                "Contract with {$contract['contractor_name']} expires on {$contract['end_date']}.",
                base_url('contractors/' . $contract['id'])
            );
        }
    }
}
