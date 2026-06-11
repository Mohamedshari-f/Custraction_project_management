<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

class ContractorModel extends Model
{
    protected string $table = 'contractors';

    public function getWithPayments(int $id): ?array
    {
        $contractor = $this->find($id);
        if (!$contractor) {
            return null;
        }

        $contractor['payments'] = Database::fetchAll(
            "SELECT cp.*, u.name AS recorded_by_name
             FROM contractor_payments cp
             LEFT JOIN users u ON cp.recorded_by = u.id
             WHERE cp.contractor_id = ?
             ORDER BY cp.payment_date DESC",
            [$id]
        );

        $contractor['remaining_amount'] = (float) $contractor['contract_amount']
            - (float) $contractor['paid_amount'];

        return $contractor;
    }

    public function getByProject(int $projectId): array
    {
        return Database::fetchAll(
            "SELECT * FROM {$this->table}
             WHERE project_id = ?
             ORDER BY contractor_name ASC",
            [$projectId]
        );
    }

    public function getActive(): array
    {
        return Database::fetchAll(
            "SELECT c.*, p.project_name
             FROM {$this->table} c
             LEFT JOIN projects p ON c.project_id = p.id
             WHERE c.status = 'active'
             ORDER BY c.end_date ASC"
        );
    }

    public function getExpiringSoon(int $days = 30): array
    {
        return Database::fetchAll(
            "SELECT c.*, p.project_name
             FROM {$this->table} c
             LEFT JOIN projects p ON c.project_id = p.id
             WHERE c.status = 'active'
               AND c.end_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL ? DAY)
             ORDER BY c.end_date ASC",
            [$days]
        );
    }
}
