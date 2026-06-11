<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

class MilestoneModel extends Model
{
    protected string $table = 'project_milestones';

    public function getByProject(int $projectId): array
    {
        return Database::fetchAll(
            "SELECT * FROM {$this->table}
             WHERE project_id = ?
             ORDER BY due_date ASC",
            [$projectId]
        );
    }

    public function getDelayed(?int $projectId = null): array
    {
        $params = [];
        $projectFilter = '';

        if ($projectId !== null) {
            $projectFilter = ' AND pm.project_id = ?';
            $params[] = $projectId;
        }

        return Database::fetchAll(
            "SELECT pm.*, p.project_name, p.project_code
             FROM {$this->table} pm
             JOIN projects p ON pm.project_id = p.id
             WHERE pm.status IN ('pending', 'in_progress', 'delayed')
               AND pm.due_date < CURDATE()
               {$projectFilter}
             ORDER BY pm.due_date ASC",
            $params
        );
    }

    public function getUpcoming(int $days = 14, ?int $projectId = null): array
    {
        $params = [$days];
        $projectFilter = '';

        if ($projectId !== null) {
            $projectFilter = ' AND pm.project_id = ?';
            $params[] = $projectId;
        }

        return Database::fetchAll(
            "SELECT pm.*, p.project_name, p.project_code
             FROM {$this->table} pm
             JOIN projects p ON pm.project_id = p.id
             WHERE pm.status != 'completed'
               AND pm.due_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL ? DAY)
               {$projectFilter}
             ORDER BY pm.due_date ASC",
            $params
        );
    }

    public function markCompleted(int $id, ?string $completedDate = null): int
    {
        return $this->update($id, [
            'status' => 'completed',
            'completed_date' => $completedDate ?? date('Y-m-d'),
        ]);
    }

    public function getProjectSummary(int $projectId): array
    {
        return Database::fetch(
            "SELECT
                COUNT(*) AS total_milestones,
                SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) AS completed_count,
                SUM(CASE WHEN status = 'delayed' THEN 1 ELSE 0 END) AS delayed_count,
                SUM(CASE WHEN status IN ('pending', 'in_progress') AND due_date < CURDATE() THEN 1 ELSE 0 END) AS overdue_count
             FROM {$this->table}
             WHERE project_id = ?",
            [$projectId]
        ) ?? [];
    }
}
