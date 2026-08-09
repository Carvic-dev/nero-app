<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Flash;
use App\Core\RateLimiter;
use App\Core\View;
use App\Models\User;

final class AuthController
{
    public function mostrarLogin(): void
    {
        if (Auth::check()) {
            header('Location: /');
            return;
        }

        View::render('auth/login', ['titulo' => 'Entrar']);
    }

    public function login(): void
    {
        $email = trim((string) ($_POST['email'] ?? ''));
        $senha = (string) ($_POST['senha'] ?? '');

        $ip = RateLimiter::ipCliente();
        $dentroDoLimiteIp = RateLimiter::permitido("login:ip:{$ip}", 20, 900);
        $dentroDoLimiteEmail = $email === ''
            || RateLimiter::permitido('login:email:' . strtolower($email), 8, 900);

        if (!$dentroDoLimiteIp || !$dentroDoLimiteEmail) {
            Flash::set('erro', 'Muitas tentativas. Aguarde alguns minutos e tente novamente.');
            header('Location: /login');
            return;
        }

        $user = $email !== '' ? User::findByEmail($email) : null;

        if (!$user || !password_verify($senha, $user['password_hash'])) {
            Flash::set('erro', 'E-mail ou senha inválidos.');
            header('Location: /login');
            return;
        }

        Auth::login((int) $user['id']);
        header('Location: /');
    }

    public function mostrarRegistro(): void
    {
        if (Auth::check()) {
            header('Location: /');
            return;
        }

        View::render('auth/registro', ['titulo' => 'Criar conta']);
    }

    public function registrar(): void
    {
        $ip = RateLimiter::ipCliente();
        if (!RateLimiter::permitido("registro:ip:{$ip}", 5, 3600)) {
            Flash::set('erro', 'Muitas tentativas de cadastro. Aguarde um pouco e tente novamente.');
            header('Location: /registro');
            return;
        }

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
        header('Location: /');
    }

    public function logout(): void
    {
        Auth::logout();
        header('Location: /login');
    }
}
