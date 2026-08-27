<?php

declare(strict_types=1);

use App\Core\Auth;

const ROOT_PATH = __DIR__;



spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (strncmp($class, $prefix, strlen($prefix)) !== 0) {
        return;
    }

    $relativeClass = substr($class, strlen($prefix));
    $file = ROOT_PATH . '/app/' . str_replace('\\', '/', $relativeClass) . '.php';
    if (is_file($file)) {
        require $file;
    }
});

date_default_timezone_set(getenv('APP_TIMEZONE') ?: 'America/Sao_Paulo');

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_name('jm_service_session');
    session_set_cookie_params([
        'httponly' => true,
        'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'samesite' => 'Lax',
    ]);
    session_start();
}

function config(string $key, mixed $default = null): mixed
{
    $value = getenv($key);

    if ($value === false) {
        return $default;
    }

    return $value;
}

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function base_path(): string
{
    $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/index.php');
    $directory = str_replace('\\', '/', dirname($scriptName));
    $directory = trim($directory, '/.');

    if ($directory === '') {
        return '';
    }

    return '/' . $directory;
}

function url(string $route = '', array $parameters = []): string
{
    $query = $parameters;
    if ($route !== '') {
        $query = ['route' => $route] + $query;
    }

    $address = base_path() . '/index.php';

    if ($query) {
        $address .= '?' . http_build_query($query);
    }

    return $address;
}

function asset(string $path): string
{
    return base_path() . '/' . ltrim($path, '/');
}

function redirect(string $route, array $parameters = []): never
{
    header('Location: ' . url($route, $parameters));
    exit;
}

function require_authentication(): void
{
    if (!Auth::check()) {
        \App\Core\Flash::add('error', 'Faça login para acessar esta página.');
        redirect('login');
    }
}
