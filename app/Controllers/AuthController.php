<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\AuditLog;
use App\Core\Controller;
use App\Core\Database;
use App\Models\UserModel;

class AuthController extends Controller
{
    private UserModel $users;

    public function __construct()
    {
        $this->users = new UserModel();
    }

    public function showLogin(): void
    {
        if (Auth::check()) {
            $this->redirect('dashboard');
        }
        $this->view('auth/login', [], 'layouts/guest');
    }

    public function login(): void
    {
        $this->validateCsrf();

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $errors = $this->validate(
            ['email' => $email, 'password' => $password],
            ['email' => 'required|email', 'password' => 'required|min:6']
        );

        if ($errors) {
            $this->setOld(['email' => $email]);
            flash('errors', $errors);
            $this->redirect('login');
        }

        if (!Auth::attempt($email, $password)) {
            $this->setOld(['email' => $email]);
            flash('error', 'Invalid email or password.');
            $this->redirect('login');
        }

        $this->clearOld();
        flash('success', 'Welcome back, ' . e(auth_user()['name'] ?? '') . '!');
        $this->redirect('dashboard');
    }

    public function logout(): void
    {
        $this->validateCsrf();
        Auth::logout();
        flash('success', 'You have been logged out.');
        $this->redirect('login');
    }

    public function forgotPassword(): void
    {
        if (Auth::check()) {
            $this->redirect('dashboard');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();

            $email = trim($_POST['email'] ?? '');
            $errors = $this->validate(['email' => $email], ['email' => 'required|email']);

            if ($errors) {
                $this->setOld(['email' => $email]);
                flash('errors', $errors);
                $this->redirect('forgot-password');
            }

            $user = $this->users->findByEmail($email);
            if ($user) {
                $token = bin2hex(random_bytes(32));
                Database::delete('password_resets', 'email = ?', [$email]);
                Database::insert('password_resets', [
                    'email' => $email,
                    'token' => hash('sha256', $token),
                    'expires_at' => date('Y-m-d H:i:s', strtotime('+1 hour')),
                ]);
                flash('success', 'If an account exists for that email, a reset link has been generated.');
                flash('reset_token', $token);
            } else {
                flash('success', 'If an account exists for that email, a reset link has been generated.');
            }

            $this->redirect('forgot-password');
        }

        $this->view('auth/forgot-password', [], 'layouts/guest');
    }

    public function resetPassword(string $token): void
    {
        if (Auth::check()) {
            $this->redirect('dashboard');
        }

        $hashedToken = hash('sha256', $token);
        $reset = Database::fetch(
            'SELECT * FROM password_resets WHERE token = ? AND expires_at > NOW()',
            [$hashedToken]
        );

        if (!$reset) {
            flash('error', 'Invalid or expired reset token.');
            $this->redirect('forgot-password');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();

            $password = $_POST['password'] ?? '';
            $confirm = $_POST['password_confirmation'] ?? '';

            $errors = $this->validate(
                ['password' => $password],
                ['password' => 'required|min:8']
            );

            if ($password !== $confirm) {
                $errors['password_confirmation'] = 'Passwords do not match.';
            }

            if ($errors) {
                flash('errors', $errors);
                $this->redirect('reset-password/' . $token);
            }

            $user = $this->users->findByEmail($reset['email']);
            if ($user) {
                $this->users->updatePassword((int) $user['id'], $password);
                AuditLog::log((int) $user['id'], 'password_reset', 'Password reset via email link', 'users', (int) $user['id']);
            }

            Database::delete('password_resets', 'email = ?', [$reset['email']]);
            flash('success', 'Password has been reset. You can now log in.');
            $this->redirect('login');
        }

        $this->view('auth/reset-password', ['token' => $token], 'layouts/guest');
    }
}
