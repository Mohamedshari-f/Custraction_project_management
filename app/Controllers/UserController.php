<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\AuditLog;
use App\Core\Auth;
use App\Core\Controller;
use App\Models\RoleModel;
use App\Models\UserModel;

class UserController extends Controller
{
    private UserModel $users;
    private RoleModel $roles;

    public function __construct()
    {
        $this->users = new UserModel();
        $this->roles = new RoleModel();
    }

    public function index(): void
    {
        $this->requirePermission('users.manage');

        $page = max(1, (int) ($_GET['page'] ?? 1));
        $search = trim($_GET['search'] ?? '');

        if ($search) {
            $users = $this->users->getAllWithRoles();
            $users = array_filter($users, fn($u) =>
                stripos($u['name'], $search) !== false || stripos($u['email'], $search) !== false
            );
            $pagination = ['items' => array_values($users), 'total' => count($users), 'page' => 1, 'total_pages' => 1];
        } else {
            $pagination = $this->users->paginate($page, 15, '1=1', [], 'name ASC');
        }

        $this->view('users/index', [
            'users' => $pagination['items'],
            'pagination' => $pagination,
            'search' => $search,
        ]);
    }

    public function create(): void
    {
        $this->requirePermission('users.manage');
        $this->view('users/create', ['roles' => $this->roles->all('name ASC')]);
    }

    public function store(): void
    {
        $this->requirePermission('users.manage');
        $this->validateCsrf();

        $data = [
            'name' => trim($_POST['name'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'phone' => trim($_POST['phone'] ?? ''),
            'role_id' => (int) ($_POST['role_id'] ?? 0),
            'password' => $_POST['password'] ?? '',
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
        ];

        $errors = $this->validate(
            ['name' => $data['name'], 'email' => $data['email'], 'password' => $data['password']],
            ['name' => 'required|min:2', 'email' => 'required|email', 'password' => 'required|min:8']
        );

        if ($data['role_id'] <= 0) {
            $errors['role_id'] = 'Role is required.';
        }

        if ($this->users->findByEmail($data['email'])) {
            $errors['email'] = 'Email already in use.';
        }

        if ($errors) {
            $this->setOld($data);
            flash('errors', $errors);
            $this->redirect('users/create');
        }

        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        $id = $this->users->create($data);

        AuditLog::log(Auth::id(), 'create', "Created user: {$data['name']}", 'users', $id, null, [
            'name' => $data['name'], 'email' => $data['email'], 'role_id' => $data['role_id'],
        ]);

        flash('success', 'User created successfully.');
        $this->redirect('users');
    }

    public function edit(int $id): void
    {
        $this->requirePermission('users.manage');

        $user = $this->users->findWithRole($id);
        if (!$user) {
            flash('error', 'User not found.');
            $this->redirect('users');
        }

        $this->view('users/edit', [
            'user' => $user,
            'roles' => $this->roles->all('name ASC'),
        ]);
    }

    public function update(int $id): void
    {
        $this->requirePermission('users.manage');
        $this->validateCsrf();

        $user = $this->users->find($id);
        if (!$user) {
            flash('error', 'User not found.');
            $this->redirect('users');
        }

        $data = [
            'name' => trim($_POST['name'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'phone' => trim($_POST['phone'] ?? ''),
            'role_id' => (int) ($_POST['role_id'] ?? 0),
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
        ];

        $errors = $this->validate(
            ['name' => $data['name'], 'email' => $data['email']],
            ['name' => 'required|min:2', 'email' => 'required|email']
        );

        $existing = $this->users->findByEmail($data['email']);
        if ($existing && (int) $existing['id'] !== $id) {
            $errors['email'] = 'Email already in use.';
        }

        if (!empty($_POST['password'])) {
            $password = $_POST['password'];
            if (strlen($password) < 8) {
                $errors['password'] = 'Password must be at least 8 characters.';
            } else {
                $data['password'] = password_hash($password, PASSWORD_DEFAULT);
            }
        }

        if ($errors) {
            $this->setOld($data);
            flash('errors', $errors);
            $this->redirect("users/{$id}/edit");
        }

        $this->users->update($id, $data);
        AuditLog::log(Auth::id(), 'update', "Updated user: {$data['name']}", 'users', $id, $user, $data);

        flash('success', 'User updated successfully.');
        $this->redirect('users');
    }

    public function delete(int $id): void
    {
        $this->requirePermission('users.manage');
        $this->validateCsrf();

        if ($id === Auth::id()) {
            flash('error', 'You cannot delete your own account.');
            $this->redirect('users');
        }

        $user = $this->users->find($id);
        if (!$user) {
            flash('error', 'User not found.');
            $this->redirect('users');
        }

        $this->users->delete($id);
        AuditLog::log(Auth::id(), 'delete', "Deleted user: {$user['name']}", 'users', $id, $user);

        flash('success', 'User deleted successfully.');
        $this->redirect('users');
    }
}
