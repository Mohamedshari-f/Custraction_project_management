<?php

declare(strict_types=1);

namespace App\Core;

abstract class Controller
{
    protected function view(string $view, array $data = [], string $layout = 'layouts/main'): void
    {
        View::render($view, $data, $layout);
    }

    protected function json(array $data, int $code = 200): never
    {
        json_response($data, $code);
    }

    protected function redirect(string $path): never
    {
        redirect(base_url($path));
    }

    protected function validateCsrf(): void
    {
        if (!CSRF::verifyRequest()) {
            flash('error', 'Invalid security token. Please try again.');
            $this->redirect($_SERVER['HTTP_REFERER'] ?? '/');
        }
    }

    protected function setOld(array $data): void
    {
        $_SESSION['_old'] = $data;
    }

    protected function clearOld(): void
    {
        unset($_SESSION['_old']);
    }

    protected function validate(array $data, array $rules): array
    {
        $errors = [];
        foreach ($rules as $field => $ruleSet) {
            $value = trim($data[$field] ?? '');
            $fieldRules = explode('|', $ruleSet);
            foreach ($fieldRules as $rule) {
                if ($rule === 'required' && $value === '') {
                    $errors[$field] = ucfirst(str_replace('_', ' ', $field)) . ' is required.';
                    break;
                }
                if (str_starts_with($rule, 'min:')) {
                    $min = (int) substr($rule, 4);
                    if (strlen($value) < $min) {
                        $errors[$field] = ucfirst(str_replace('_', ' ', $field)) . " must be at least {$min} characters.";
                        break;
                    }
                }
                if ($rule === 'email' && $value && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $errors[$field] = 'Invalid email address.';
                    break;
                }
                if ($rule === 'numeric' && $value !== '' && !is_numeric($value)) {
                    $errors[$field] = ucfirst(str_replace('_', ' ', $field)) . ' must be a number.';
                    break;
                }
            }
        }
        return $errors;
    }

    protected function wantsJson(): bool
    {
        return (isset($_GET['format']) && $_GET['format'] === 'json')
            || str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')
            || !empty($_SERVER['HTTP_X_REQUESTED_WITH']);
    }

    protected function requirePermission(string $permission): void
    {
        if (!\App\Core\Auth::check()) {
            if ($this->wantsJson()) {
                $this->json(['error' => 'Unauthorized'], 401);
            }
            $this->redirect('login');
        }
        if (!can($permission)) {
            if ($this->wantsJson()) {
                $this->json(['error' => 'Forbidden'], 403);
            }
            http_response_code(403);
            \App\Core\View::render('errors/403', [], 'layouts/main');
            exit;
        }
    }

    protected function requireAnyPermission(array $permissions): void
    {
        if (!\App\Core\Auth::check()) {
            if ($this->wantsJson()) {
                $this->json(['error' => 'Unauthorized'], 401);
            }
            $this->redirect('login');
        }
        foreach ($permissions as $perm) {
            if (can($perm)) {
                return;
            }
        }
        if ($this->wantsJson()) {
            $this->json(['error' => 'Forbidden'], 403);
        }
        http_response_code(403);
        \App\Core\View::render('errors/403', [], 'layouts/main');
        exit;
    }

    protected function uploadFile(array $file, string $directory, array $allowed = []): ?string
    {
        if ($file['error'] !== UPLOAD_ERR_OK || empty($file['name'])) {
            return null;
        }
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = $allowed ?: config('app.allowed_extensions');
        if (!in_array($ext, $allowed, true)) {
            return null;
        }
        if ($file['size'] > config('app.upload_max_size')) {
            return null;
        }
        $filename = uniqid('file_', true) . '.' . $ext;
        $uploadPath = dirname(__DIR__, 2) . '/public/uploads/' . trim($directory, '/');
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }
        if (move_uploaded_file($file['tmp_name'], $uploadPath . '/' . $filename)) {
            return $directory . '/' . $filename;
        }
        return null;
    }
}
