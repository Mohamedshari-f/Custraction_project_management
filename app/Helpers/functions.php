<?php

declare(strict_types=1);

function env(string $key, mixed $default = null): mixed
{
    static $loaded = false;
    if (!$loaded) {
        $envFile = dirname(__DIR__, 2) . '/.env';
        if (file_exists($envFile)) {
            $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lines as $line) {
                if (str_starts_with(trim($line), '#')) {
                    continue;
                }
                if (str_contains($line, '=')) {
                    [$name, $value] = explode('=', $line, 2);
                    $_ENV[trim($name)] = trim($value, " \t\n\r\0\x0B\"'");
                }
            }
        }
        $loaded = true;
    }
    return $_ENV[$key] ?? $default;
}

function config(string $key, mixed $default = null): mixed
{
    static $configs = [];
    [$file, $item] = array_pad(explode('.', $key, 2), 2, null);
    if (!isset($configs[$file])) {
        $path = dirname(__DIR__, 2) . "/config/{$file}.php";
        $configs[$file] = file_exists($path) ? require $path : [];
    }
    if ($item === null) {
        return $configs[$file] ?? $default;
    }
    return $configs[$file][$item] ?? $default;
}

function base_url(string $path = ''): string
{
    $base = rtrim(config('app.url'), '/');
    return $path ? $base . '/' . ltrim($path, '/') : $base;
}

function asset(string $path): string
{
    return base_url('assets/' . ltrim($path, '/'));
}

function redirect(string $url): never
{
    header('Location: ' . $url);
    exit;
}

function old(string $key, mixed $default = ''): mixed
{
    return $_SESSION['_old'][$key] ?? $default;
}

function flash(string $key, mixed $value = null): mixed
{
    if ($value !== null) {
        $_SESSION['_flash'][$key] = $value;
        return null;
    }
    $val = $_SESSION['_flash'][$key] ?? null;
    unset($_SESSION['_flash'][$key]);
    return $val;
}

function csrf_token(): string
{
    return \App\Core\CSRF::token();
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf_token" value="' . e(csrf_token()) . '">';
}

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function format_currency(float $amount): string
{
    return '$' . number_format($amount, 2);
}

function format_date(?string $date, string $format = 'M d, Y'): string
{
    if (!$date) {
        return '-';
    }
    return date($format, strtotime($date));
}

function can(string $permission): bool
{
    return \App\Core\Auth::can($permission);
}

function auth_user(): ?array
{
    return \App\Core\Auth::user();
}

function is_active_route(string $route): string
{
    $current = $_SERVER['REQUEST_URI'] ?? '';
    return str_contains($current, $route) ? 'active' : '';
}

function json_response(array $data, int $code = 200): never
{
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}
