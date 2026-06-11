<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

class UserModel extends Model
{
    protected string $table = 'users';

    public function findByEmail(string $email): ?array
    {
        return Database::fetch(
            "SELECT * FROM {$this->table} WHERE email = ?",
            [$email]
        );
    }

    public function getAllWithRoles(): array
    {
        return Database::fetchAll(
            "SELECT u.*, r.name AS role_name, r.slug AS role_slug
             FROM {$this->table} u
             JOIN roles r ON u.role_id = r.id
             ORDER BY u.name ASC"
        );
    }

    public function updatePassword(int $id, string $password): int
    {
        return $this->update($id, [
            'password' => password_hash($password, PASSWORD_DEFAULT),
        ]);
    }

    public function findWithRole(int $id): ?array
    {
        return Database::fetch(
            "SELECT u.*, r.name AS role_name, r.slug AS role_slug
             FROM {$this->table} u
             JOIN roles r ON u.role_id = r.id
             WHERE u.id = ?",
            [$id]
        );
    }

    public function getActive(): array
    {
        return Database::fetchAll(
            "SELECT u.*, r.name AS role_name
             FROM {$this->table} u
             JOIN roles r ON u.role_id = r.id
             WHERE u.is_active = 1
             ORDER BY u.name ASC"
        );
    }
}
