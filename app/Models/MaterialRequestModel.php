<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

class MaterialRequestModel extends Model
{
    protected string $table = 'material_requests';

    public function getWithDetails(int $id): ?array
    {
        return Database::fetch(
            "SELECT mr.*,
                    p.project_name, p.project_code,
                    m.material_name, m.unit, m.category,
                    req.name AS requester_name,
                    appr.name AS approver_name,
                    iss.name AS issuer_name
             FROM {$this->table} mr
             JOIN projects p ON mr.project_id = p.id
             JOIN materials m ON mr.material_id = m.id
             JOIN users req ON mr.requested_by = req.id
             LEFT JOIN users appr ON mr.approved_by = appr.id
             LEFT JOIN users iss ON mr.issued_by = iss.id
             WHERE mr.id = ?",
            [$id]
        );
    }

    public function getPending(): array
    {
        return Database::fetchAll(
            "SELECT mr.*,
                    p.project_name, p.project_code,
                    m.material_name, m.unit,
                    u.name AS requester_name
             FROM {$this->table} mr
             JOIN projects p ON mr.project_id = p.id
             JOIN materials m ON mr.material_id = m.id
             JOIN users u ON mr.requested_by = u.id
             WHERE mr.status = 'pending'
             ORDER BY mr.request_date ASC, mr.created_at ASC"
        );
    }

    public function getByProject(int $projectId): array
    {
        return Database::fetchAll(
            "SELECT mr.*, m.material_name, m.unit, u.name AS requester_name
             FROM {$this->table} mr
             JOIN materials m ON mr.material_id = m.id
             JOIN users u ON mr.requested_by = u.id
             WHERE mr.project_id = ?
             ORDER BY mr.request_date DESC",
            [$projectId]
        );
    }

    public function getByStatus(string $status): array
    {
        return Database::fetchAll(
            "SELECT mr.*,
                    p.project_name,
                    m.material_name,
                    u.name AS requester_name
             FROM {$this->table} mr
             JOIN projects p ON mr.project_id = p.id
             JOIN materials m ON mr.material_id = m.id
             JOIN users u ON mr.requested_by = u.id
             WHERE mr.status = ?
             ORDER BY mr.request_date DESC",
            [$status]
        );
    }
}
