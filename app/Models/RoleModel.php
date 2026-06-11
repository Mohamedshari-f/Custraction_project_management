<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

class RoleModel extends Model
{
    protected string $table = 'roles';

    public function getWithPermissions(int $id): ?array
    {
        $role = $this->find($id);
        if (!$role) {
            return null;
        }

        $role['permissions'] = Database::fetchAll(
            "SELECT p.*
             FROM permissions p
             JOIN role_permissions rp ON p.id = rp.permission_id
             WHERE rp.role_id = ?
             ORDER BY p.module, p.name",
            [$id]
        );

        return $role;
    }

    public function assignPermissions(int $roleId, array $permissionIds): void
    {
        Database::delete('role_permissions', 'role_id = ?', [$roleId]);

        foreach ($permissionIds as $permissionId) {
            Database::insert('role_permissions', [
                'role_id' => $roleId,
                'permission_id' => (int) $permissionId,
            ]);
        }
    }

    public function getAllWithPermissionCount(): array
    {
        return Database::fetchAll(
            "SELECT r.*, COUNT(rp.permission_id) AS permission_count
             FROM {$this->table} r
             LEFT JOIN role_permissions rp ON r.id = rp.role_id
             GROUP BY r.id
             ORDER BY r.name ASC"
        );
    }
}
