<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Flash;
use App\Core\View;
use App\Models\User;

class AuthController
{
    public function showLogin(): void
    {
        if (Auth::check()) {
            redirect('dashboard');
        }
        View::render('auth/login', ['title' => 'Entrar']);
    }

    public function login(): void
    {
        Csrf::validateRequest();
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $user = null;

        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $userModel = new User();
            $user = $userModel->findActiveByEmail($email);
        }

        if (!$user || !password_verify($password, $user['password'])) {
            Flash::add('error', 'Ops, e-mail ou senha inválido.');
            redirect('login');
        }

        Auth::login($user);
        Flash::add('success', 'Bem-vindo, ' . $user['name'] . '!');
        redirect('dashboard');
    }

    public function logout(): void
    {
        Csrf::validateRequest();
        Auth::logout();
        Flash::add('success', 'Você saiu do sistema com segurança.');
        redirect('login');
    }
}
