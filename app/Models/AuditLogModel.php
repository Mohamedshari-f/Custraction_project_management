<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

class AuditLogModel extends Model
{
    protected string $table = 'audit_logs';

    public function getRecent(int $limit = 50): array
    {
        return Database::fetchAll(
            "SELECT al.*, u.name AS user_name, u.email AS user_email
             FROM {$this->table} al
             LEFT JOIN users u ON al.user_id = u.id
             ORDER BY al.created_at DESC
             LIMIT {$limit}"
        );
    }

    public function getByUser(int $userId, int $limit = 50): array
    {
        return Database::fetchAll(
            "SELECT * FROM {$this->table}
             WHERE user_id = ?
             ORDER BY created_at DESC
             LIMIT {$limit}",
            [$userId]
        );
    }

    public function getByModule(string $module, int $limit = 50): array
    {
        return Database::fetchAll(
            "SELECT al.*, u.name AS user_name
             FROM {$this->table} al
             LEFT JOIN users u ON al.user_id = u.id
             WHERE al.module = ?
             ORDER BY al.created_at DESC
             LIMIT {$limit}",
            [$module]
        );
    }

    public function getByRecord(string $module, int $recordId): array
    {
        return Database::fetchAll(
            "SELECT al.*, u.name AS user_name
             FROM {$this->table} al
             LEFT JOIN users u ON al.user_id = u.id
             WHERE al.module = ? AND al.record_id = ?
             ORDER BY al.created_at DESC",
            [$module, $recordId]
        );
    }

    public function log(
        ?int $userId,
        string $action,
        string $description,
        ?string $module = null,
        ?int $recordId = null,
        ?array $oldValues = null,
        ?array $newValues = null,
        ?string $ipAddress = null,
        ?string $userAgent = null
    ): int {
        return $this->create([
            'user_id' => $userId,
            'action' => $action,
            'module' => $module,
            'record_id' => $recordId,
            'description' => $description,
            'old_values' => $oldValues !== null ? json_encode($oldValues) : null,
            'new_values' => $newValues !== null ? json_encode($newValues) : null,
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent,
        ]);
    }
}
