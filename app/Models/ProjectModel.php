<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

class ProjectModel extends Model
{
    protected string $table = 'projects';

    public function getActive(): array
    {
        return Database::fetchAll(
            "SELECT * FROM {$this->table}
             WHERE status = 'active'
             ORDER BY start_date DESC"
        );
    }

    public function getDelayed(): array
    {
        return Database::fetchAll(
            "SELECT * FROM {$this->table}
             WHERE status IN ('active', 'planning')
               AND end_date < CURDATE()
               AND progress_percentage < 100
             ORDER BY end_date ASC"
        );
    }

    public function getWithStats(int $id): ?array
    {
        $project = $this->find($id);
        if (!$project) {
            return null;
        }

        $stats = Database::fetch(
            "SELECT
                (SELECT COUNT(*) FROM workers WHERE project_id = ? AND is_active = 1) AS worker_count,
                (SELECT COUNT(*) FROM material_requests WHERE project_id = ? AND status = 'pending') AS pending_requests,
                (SELECT COALESCE(SUM(amount), 0) FROM expenses WHERE project_id = ?) AS total_expenses,
                (SELECT COALESCE(SUM(allocated_amount), 0) FROM budgets WHERE project_id = ?) AS total_budget,
                (SELECT COALESCE(SUM(spent_amount), 0) FROM budgets WHERE project_id = ?) AS total_spent,
                (SELECT COUNT(*) FROM project_milestones WHERE project_id = ? AND status != 'completed') AS open_milestones",
            [$id, $id, $id, $id, $id, $id]
        );

        return array_merge($project, $stats ?? []);
    }

    public function search(string $term): array
    {
        $like = '%' . $term . '%';

        return Database::fetchAll(
            "SELECT * FROM {$this->table}
             WHERE project_name LIKE ?
                OR project_code LIKE ?
                OR client_name LIKE ?
                OR location LIKE ?
             ORDER BY created_at DESC",
            [$like, $like, $like, $like]
        );
    }

    public function getByStatus(string $status): array
    {
        return Database::fetchAll(
            "SELECT * FROM {$this->table} WHERE status = ? ORDER BY start_date DESC",
            [$status]
        );
    }
}
