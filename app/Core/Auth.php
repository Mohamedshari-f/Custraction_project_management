<?php

declare(strict_types=1);

namespace App\Core;

class Auth
{
    private const SESSION_KEY = 'auth_user';

    public static function attempt(string $email, string $password): bool
    {
        $user = Database::fetch(
            'SELECT u.*, r.name as role_name, r.slug as role_slug
             FROM users u
             JOIN roles r ON u.role_id = r.id
             WHERE u.email = ? AND u.is_active = 1',
            [$email]
        );

        if (!$user || !password_verify($password, $user['password'])) {
            return false;
        }

        unset($user['password']);
        $user['permissions'] = self::loadPermissions((int) $user['role_id']);
        Session::regenerate();
        Session::set(self::SESSION_KEY, $user);

        Database::update('users', [
            'last_login_at' => date('Y-m-d H:i:s'),
        ], 'id = ?', [$user['id']]);

        AuditLog::log((int) $user['id'], 'login', 'User logged in');

        return true;
    }

    public static function user(): ?array
    {
        return Session::get(self::SESSION_KEY);
    }

    public static function id(): ?int
    {
        $user = self::user();
        return $user ? (int) $user['id'] : null;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function logout(): void
    {
        $userId = self::id();
        if ($userId) {
            AuditLog::log($userId, 'logout', 'User logged out');
        }
        Session::remove(self::SESSION_KEY);
        Session::destroy();
    }

    public static function can(string $permission): bool
    {
        $user = self::user();
        if (!$user) {
            return false;
        }
        if ($user['role_slug'] === 'super-admin') {
            return true;
        }
        return in_array($permission, $user['permissions'] ?? [], true);
    }

    public static function hasRole(string ...$roles): bool
    {
        $user = self::user();
        if (!$user) {
            return false;
        }
        return in_array($user['role_slug'], $roles, true);
    }

    private static function loadPermissions(int $roleId): array
    {
        $rows = Database::fetchAll(
            'SELECT p.slug FROM permissions p
             JOIN role_permissions rp ON p.id = rp.permission_id
             WHERE rp.role_id = ?',
            [$roleId]
        );
        return array_column($rows, 'slug');
    }

    public static function refreshUser(): void
    {
        $userId = self::id();
        if (!$userId) {
            return;
        }
        $user = Database::fetch(
            'SELECT u.*, r.name as role_name, r.slug as role_slug
             FROM users u JOIN roles r ON u.role_id = r.id
             WHERE u.id = ? AND u.is_active = 1',
            [$userId]
        );
        if ($user) {
            unset($user['password']);
            $user['permissions'] = self::loadPermissions((int) $user['role_id']);
            Session::set(self::SESSION_KEY, $user);
        }
    }
}
