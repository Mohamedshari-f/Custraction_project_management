<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

class PayrollModel extends Model
{
    protected string $table = 'payroll';

    public function getByPeriod(int $month, int $year): array
    {
        return Database::fetchAll(
            "SELECT pr.*, w.full_name, w.employee_id, w.position
             FROM {$this->table} pr
             JOIN workers w ON pr.worker_id = w.id
             WHERE pr.month = ? AND pr.year = ?
             ORDER BY w.full_name ASC",
            [$month, $year]
        );
    }

    public function getByWorker(int $workerId): array
    {
        return Database::fetchAll(
            "SELECT * FROM {$this->table}
             WHERE worker_id = ?
             ORDER BY year DESC, month DESC",
            [$workerId]
        );
    }

    public function findByWorkerPeriod(int $workerId, int $month, int $year): ?array
    {
        return Database::fetch(
            "SELECT * FROM {$this->table}
             WHERE worker_id = ? AND month = ? AND year = ?",
            [$workerId, $month, $year]
        );
    }

    public function getPeriodSummary(int $month, int $year): array
    {
        return Database::fetch(
            "SELECT
                COUNT(*) AS total_records,
                COALESCE(SUM(basic_salary), 0) AS total_basic,
                COALESCE(SUM(overtime), 0) AS total_overtime,
                COALESCE(SUM(bonuses), 0) AS total_bonuses,
                COALESCE(SUM(deductions), 0) AS total_deductions,
                COALESCE(SUM(net_salary), 0) AS total_net,
                SUM(CASE WHEN status = 'paid' THEN 1 ELSE 0 END) AS paid_count,
                SUM(CASE WHEN status = 'draft' THEN 1 ELSE 0 END) AS draft_count
             FROM {$this->table}
             WHERE month = ? AND year = ?",
            [$month, $year]
        ) ?? [];
    }
}
