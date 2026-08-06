<?php

declare(strict_types=1);

use Dotenv\Dotenv;

require_once __DIR__ . '/../vendor/autoload.php';

$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->safeLoad();

// Em produção (Render, Railway etc.) não existe .env — as variáveis vêm
// direto do ambiente do processo, então $_ENV pode estar vazio e é
// preciso cair pra getenv().
$env = static function (string $key, string $default = ''): string {
    if (isset($_ENV[$key]) && $_ENV[$key] !== '') {
        return (string) $_ENV[$key];
    }

    $valor = getenv($key);

    return $valor !== false && $valor !== '' ? $valor : $default;
};

return [
    'host' => $env('DB_HOST'),
    'port' => $env('DB_PORT', '5432'),
    'name' => $env('DB_NAME', 'postgres'),
    'user' => $env('DB_USER'),
    'pass' => $env('DB_PASS'),
];
