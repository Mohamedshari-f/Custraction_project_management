<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

class WorkerModel extends Model
{
    protected string $table = 'workers';

    public function findByEmployeeId(string $employeeId): ?array
    {
        return Database::fetch(
            "SELECT * FROM {$this->table} WHERE employee_id = ?",
            [$employeeId]
        );
    }

    public function getByProject(int $projectId): array
    {
        return Database::fetchAll(
            "SELECT w.*, p.project_name
             FROM {$this->table} w
             LEFT JOIN projects p ON w.project_id = p.id
             WHERE w.project_id = ?
             ORDER BY w.full_name ASC",
            [$projectId]
        );
    }

    public function getActive(): array
    {
        return Database::fetchAll(
            "SELECT w.*, p.project_name
             FROM {$this->table} w
             LEFT JOIN projects p ON w.project_id = p.id
             WHERE w.is_active = 1
             ORDER BY w.full_name ASC"
        );
    }

    public function getByPosition(string $position): array
    {
        return Database::fetchAll(
            "SELECT w.*, p.project_name
             FROM {$this->table} w
             LEFT JOIN projects p ON w.project_id = p.id
             WHERE w.position = ? AND w.is_active = 1
             ORDER BY w.full_name ASC",
            [$position]
        );
    }

    public function search(string $term): array
    {
        $like = '%' . $term . '%';

        return Database::fetchAll(
            "SELECT w.*, p.project_name
             FROM {$this->table} w
             LEFT JOIN projects p ON w.project_id = p.id
             WHERE w.full_name LIKE ?
                OR w.employee_id LIKE ?
                OR w.phone LIKE ?
                OR w.email LIKE ?
             ORDER BY w.full_name ASC",
            [$like, $like, $like, $like]
        );
    }
}
