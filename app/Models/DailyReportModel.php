<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

class DailyReportModel extends Model
{
    protected string $table = 'daily_reports';

    public function getByProject(int $projectId): array
    {
        return Database::fetchAll(
            "SELECT dr.*, u.name AS submitted_by_name
             FROM {$this->table} dr
             JOIN users u ON dr.submitted_by = u.id
             WHERE dr.project_id = ?
             ORDER BY dr.report_date DESC",
            [$projectId]
        );
    }

    public function getByDateRange(int $projectId, string $startDate, string $endDate): array
    {
        return Database::fetchAll(
            "SELECT dr.*, u.name AS submitted_by_name
             FROM {$this->table} dr
             JOIN users u ON dr.submitted_by = u.id
             WHERE dr.project_id = ?
               AND dr.report_date BETWEEN ? AND ?
             ORDER BY dr.report_date DESC",
            [$projectId, $startDate, $endDate]
        );
    }

    public function findByProjectAndDate(int $projectId, string $date): ?array
    {
        return Database::fetch(
            "SELECT dr.*, u.name AS submitted_by_name, p.project_name
             FROM {$this->table} dr
             JOIN users u ON dr.submitted_by = u.id
             JOIN projects p ON dr.project_id = p.id
             WHERE dr.project_id = ? AND dr.report_date = ?",
            [$projectId, $date]
        );
    }

    public function getRecent(int $limit = 10): array
    {
        return Database::fetchAll(
            "SELECT dr.*, p.project_name, u.name AS submitted_by_name
             FROM {$this->table} dr
             JOIN projects p ON dr.project_id = p.id
             JOIN users u ON dr.submitted_by = u.id
             ORDER BY dr.report_date DESC, dr.created_at DESC
             LIMIT {$limit}"
        );
    }
}
