<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Auth;

class PermissionMiddleware
{
    private string $permission;

    public function __construct(string $permission)
    {
        $this->permission = $permission;
    }

    public function handle(): void
    {
        if (!Auth::check()) {
            redirect(base_url('login'));
        }
        if (!Auth::can($this->permission)) {
            http_response_code(403);
            \App\Core\View::render('errors/403', [], 'layouts/main');
            exit;
        }
    }
}

function permission(string $perm): PermissionMiddleware
{
    return new PermissionMiddleware($perm);
}
