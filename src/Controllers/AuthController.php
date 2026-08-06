<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Flash;
use App\Core\View;
use App\Models\User;

final class AuthController
{
    public function mostrarLogin(): void
    {
        if (Auth::check()) {
            header('Location: /periodos');
            return;
        }

        View::render('auth/login', ['titulo' => 'Entrar']);
    }

    public function login(): void
    {
        $email = trim((string) ($_POST['email'] ?? ''));
        $senha = (string) ($_POST['senha'] ?? '');

        $user = $email !== '' ? User::findByEmail($email) : null;

        if (!$user || !password_verify($senha, $user['password_hash'])) {
            Flash::set('erro', 'E-mail ou senha inválidos.');
            header('Location: /login');
            return;
        }

        Auth::login((int) $user['id']);
        header('Location: /periodos');
    }

    public function mostrarRegistro(): void
    {
        if (Auth::check()) {
            header('Location: /periodos');
            return;
        }

        View::render('auth/registro', ['titulo' => 'Criar conta']);
    }

    public function registrar(): void
    {
        $email = trim((string) ($_POST['email'] ?? ''));
        $senha = (string) ($_POST['senha'] ?? '');
        $confirmacao = (string) ($_POST['confirmacao'] ?? '');

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Flash::set('erro', 'Informe um e-mail válido.');
            header('Location: /registro');
            return;
        }

        if (strlen($senha) < 6) {
            Flash::set('erro', 'A senha precisa ter pelo menos 6 caracteres.');
            header('Location: /registro');
            return;
        }

        if ($senha !== $confirmacao) {
            Flash::set('erro', 'As senhas não conferem.');
            header('Location: /registro');
            return;
        }

        if (User::findByEmail($email)) {
            Flash::set('erro', 'Já existe uma conta com esse e-mail.');
            header('Location: /registro');
            return;
        }

        $userId = User::create($email, password_hash($senha, PASSWORD_DEFAULT));

        Auth::login($userId);
        header('Location: /periodos');
    }

    public function logout(): void
    {
        Auth::logout();
        header('Location: /login');
    }
}
