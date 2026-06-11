<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\AuditLog;
use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use App\Models\RoleModel;

class RoleController extends Controller
{
    private RoleModel $roles;

    public function __construct()
    {
        $this->roles = new RoleModel();
    }

    public function index(): void
    {
        $this->requirePermission('roles.manage');

        $this->view('roles/index', [
            'roles' => $this->roles->getAllWithPermissionCount(),
        ]);
    }

    public function edit(int $id): void
    {
        $this->requirePermission('roles.manage');

        $role = $this->roles->getWithPermissions($id);
        if (!$role) {
            flash('error', 'Role not found.');
            $this->redirect('roles');
        }

        $allPermissions = Database::fetchAll(
            'SELECT * FROM permissions ORDER BY module, name'
        );

        $grouped = [];
        foreach ($allPermissions as $perm) {
            $grouped[$perm['module']][] = $perm;
        }

        $assignedIds = array_column($role['permissions'], 'id');

        $this->view('roles/edit', [
            'role' => $role,
            'groupedPermissions' => $grouped,
            'assignedIds' => $assignedIds,
        ]);
    }

    public function update(int $id): void
    {
        $this->requirePermission('roles.manage');
        $this->validateCsrf();

        $role = $this->roles->find($id);
        if (!$role) {
            flash('error', 'Role not found.');
            $this->redirect('roles');
        }

        if ($role['slug'] === 'super-admin') {
            flash('error', 'Super Admin permissions cannot be modified.');
            $this->redirect('roles');
        }

        $permissionIds = array_map('intval', $_POST['permissions'] ?? []);
        $oldRole = $this->roles->getWithPermissions($id);

        $this->roles->assignPermissions($id, $permissionIds);

        AuditLog::log(
            Auth::id(),
            'update',
            "Updated permissions for role: {$role['name']}",
            'roles',
            $id,
            ['permissions' => array_column($oldRole['permissions'] ?? [], 'id')],
            ['permissions' => $permissionIds]
        );

        flash('success', 'Role permissions updated successfully.');
        $this->redirect('roles');
    }
}
