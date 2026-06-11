<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

class NotificationModel extends Model
{
    protected string $table = 'notifications';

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

    public function getUnread(int $userId): array
    {
        return Database::fetchAll(
            "SELECT * FROM {$this->table}
             WHERE user_id = ? AND is_read = 0
             ORDER BY created_at DESC",
            [$userId]
        );
    }

    public function getUnreadCount(int $userId): int
    {
        return $this->count('user_id = ? AND is_read = 0', [$userId]);
    }

    public function markAsRead(int $id): int
    {
        return $this->update($id, ['is_read' => 1]);
    }

    public function markAllAsRead(int $userId): int
    {
        return Database::update(
            $this->table,
            ['is_read' => 1],
            'user_id = ? AND is_read = 0',
            [$userId]
        );
    }

    public function createForUser(int $userId, string $type, string $title, string $message, ?string $link = null): int
    {
        return $this->create([
            'user_id' => $userId,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'link' => $link,
            'is_read' => 0,
        ]);
    }
}
