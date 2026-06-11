<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

class AttendanceModel extends Model
{
    protected string $table = 'attendance';

    public function getMonthlyReport(int $year, int $month, ?int $projectId = null): array
    {
        $params = [$year, $month];
        $projectFilter = '';

        if ($projectId !== null) {
            $projectFilter = ' AND a.project_id = ?';
            $params[] = $projectId;
        }

        return Database::fetchAll(
            "SELECT w.id AS worker_id, w.employee_id, w.full_name, w.position,
                    p.project_name,
                    SUM(CASE WHEN a.status = 'present' THEN 1 ELSE 0 END) AS present_days,
                    SUM(CASE WHEN a.status = 'absent' THEN 1 ELSE 0 END) AS absent_days,
                    SUM(CASE WHEN a.status = 'late' THEN 1 ELSE 0 END) AS late_days,
                    SUM(CASE WHEN a.status = 'half_day' THEN 1 ELSE 0 END) AS half_days,
                    COUNT(a.id) AS total_records
             FROM workers w
             LEFT JOIN {$this->table} a ON w.id = a.worker_id
                AND YEAR(a.attendance_date) = ?
                AND MONTH(a.attendance_date) = ?
                {$projectFilter}
             LEFT JOIN projects p ON a.project_id = p.id
             WHERE w.is_active = 1
             GROUP BY w.id, w.employee_id, w.full_name, w.position, p.project_name
             ORDER BY w.full_name ASC",
            $params
        );
    }

    public function getSummary(int $year, int $month, ?int $projectId = null): array
    {
        $params = [$year, $month];
        $projectFilter = '';

        if ($projectId !== null) {
            $projectFilter = ' AND project_id = ?';
            $params[] = $projectId;
        }

        return Database::fetch(
            "SELECT
                COUNT(*) AS total_records,
                SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) AS present_count,
                SUM(CASE WHEN status = 'absent' THEN 1 ELSE 0 END) AS absent_count,
                SUM(CASE WHEN status = 'late' THEN 1 ELSE 0 END) AS late_count,
                SUM(CASE WHEN status = 'half_day' THEN 1 ELSE 0 END) AS half_day_count,
                COUNT(DISTINCT worker_id) AS unique_workers
             FROM {$this->table}
             WHERE YEAR(attendance_date) = ?
               AND MONTH(attendance_date) = ?
               {$projectFilter}",
            $params
        ) ?? [];
    }

    public function getByWorkerAndDate(int $workerId, string $date): ?array
    {
        return Database::fetch(
            "SELECT * FROM {$this->table}
             WHERE worker_id = ? AND attendance_date = ?",
            [$workerId, $date]
        );
    }

    public function getByDate(string $date, ?int $projectId = null): array
    {
        $params = [$date];
        $projectFilter = '';

        if ($projectId !== null) {
            $projectFilter = ' AND a.project_id = ?';
            $params[] = $projectId;
        }

        return Database::fetchAll(
            "SELECT a.*, w.full_name, w.employee_id, w.position, p.project_name
             FROM {$this->table} a
             JOIN workers w ON a.worker_id = w.id
             LEFT JOIN projects p ON a.project_id = p.id
             WHERE a.attendance_date = ?
               {$projectFilter}
             ORDER BY w.full_name ASC",
            $params
        );
    }
}
