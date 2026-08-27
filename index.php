<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\ServiceController;
use App\Controllers\UserController;
use App\Core\Auth;
use App\Core\View;

$route = trim((string) ($_GET['route'] ?? ''), '/');
$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

if ($route === '') {
    if (Auth::check()) {
        $route = 'dashboard';
    } else {
        $route = 'login';
    }
}

$routes = [
    'GET' => [
        'login' => [AuthController::class, 'showLogin'],
        'register' => [UserController::class, 'showRegister'],
        'dashboard' => [DashboardController::class, 'index'],
        'services/create' => [ServiceController::class, 'create'],
        'services/edit' => [ServiceController::class, 'edit'],
    ],
    'POST' => [
        'login' => [AuthController::class, 'login'],
        'logout' => [AuthController::class, 'logout'],
        'register' => [UserController::class, 'store'],
        'services/store' => [ServiceController::class, 'store'],
        'services/update' => [ServiceController::class, 'update'],
        'services/delete' => [ServiceController::class, 'delete'],
        'services/finish' => [ServiceController::class, 'finish'],
    ],
];

if (!isset($routes[$method][$route])) {
    http_response_code(404);
    View::render('errors/404', ['title' => 'Página não encontrada']);
    exit;
}

[$controllerClass, $action] = $routes[$method][$route];
$controller = new $controllerClass();
$controller->{$action}();
