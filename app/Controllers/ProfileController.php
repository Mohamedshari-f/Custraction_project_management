<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\AuditLog;
use App\Core\Auth;
use App\Core\Controller;
use App\Models\UserModel;

class ProfileController extends Controller
{
    private UserModel $users;

    public function __construct()
    {
        $this->users = new UserModel();
    }

    public function show(): void
    {
        $this->requireAuth();
        $user = $this->users->findWithRole((int) auth_user()['id']);
        $this->view('profile/show', ['user' => $user]);
    }

    public function update(): void
    {
        $this->requireAuth();
        $this->validateCsrf();

        $userId = (int) auth_user()['id'];
        $user = $this->users->find($userId);

        $data = [
            'name' => trim($_POST['name'] ?? ''),
            'phone' => trim($_POST['phone'] ?? ''),
        ];

        $errors = $this->validate(
            ['name' => $data['name']],
            ['name' => 'required|min:2']
        );

        if ($errors) {
            $this->setOld($data);
            flash('errors', $errors);
            $this->redirect('profile');
        }

        if (!empty($_FILES['avatar']['name'])) {
            $avatar = $this->uploadFile($_FILES['avatar'], 'avatars', ['jpg', 'jpeg', 'png', 'gif']);
            if ($avatar) {
                $data['avatar'] = $avatar;
            }
        }

        $this->users->update($userId, $data);
        AuditLog::log($userId, 'update', 'Updated profile', 'profile', $userId, $user, $data);
        Auth::refreshUser();

        $this->clearOld();
        flash('success', 'Profile updated successfully.');
        $this->redirect('profile');
    }

    public function changePassword(): void
    {
        $this->requireAuth();
        $this->validateCsrf();

        $userId = (int) auth_user()['id'];
        $current = $_POST['current_password'] ?? '';
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['password_confirmation'] ?? '';

        $user = $this->users->find($userId);
        if (!$user || !password_verify($current, $user['password'])) {
            flash('error', 'Current password is incorrect.');
            $this->redirect('profile');
        }

        $errors = $this->validate(
            ['password' => $password],
            ['password' => 'required|min:8']
        );

        if ($password !== $confirm) {
            $errors['password_confirmation'] = 'Passwords do not match.';
        }

        if ($errors) {
            flash('errors', $errors);
            $this->redirect('profile');
        }

        $this->users->updatePassword($userId, $password);
        AuditLog::log($userId, 'update', 'Changed password', 'profile', $userId);

        flash('success', 'Password changed successfully.');
        $this->redirect('profile');
    }

    private function requireAuth(): void
    {
        if (!Auth::check()) {
            flash('error', 'Please log in to continue.');
            $this->redirect('login');
        }
    }
}
