<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Flash;
use App\Core\View;
use App\Models\User;

class UserController
{
    public function showRegister(): void
    {
        if (Auth::check()) {
            redirect('dashboard');
        }

        View::render('auth/register', ['title' => 'Cadastrar usuário']);
    }

    public function store(): void
    {
        Csrf::validateRequest();
        $name = trim((string) ($_POST['name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $confirmation = (string) ($_POST['password_confirmation'] ?? '');
        $errors = [];

        if (mb_strlen($name) < 3 || mb_strlen($name) > 150) {

            $errors[] = 'Informe um nome entre 3 e 150 caracteres.';
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {





            $errors[] = 'Informe um e-mail válido.';
        }

        if (strlen($password) < 8) {
            $errors[] = 'A senha deve ter pelo menos 8 caracteres.';
        }

        if ($password !== $confirmation) {

            $errors[] = 'A confirmação de senha não confere.';
        }

        $userModel = new User();
        if (!$errors && $userModel->emailExists($email)) {

            $errors[] = 'Este e-mail já está cadastrado.';
        }

        if ($errors) {

            foreach ($errors as $error) {
                Flash::add('error', $error);
            }
            
            redirect('register');
        }

        $userModel->create($name, $email, $password);
        Flash::add('success', 'Usuário cadastrado. Agora você já pode entrar.');
        redirect('login');
    }
}
