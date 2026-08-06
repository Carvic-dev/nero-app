<?php

declare(strict_types=1);

namespace App\Core;

final class Router
{
    /** @var array<string, array<int, array{pattern: string, handler: callable}>> */
    private array $routes = [
        'GET' => [],
        'POST' => [],
    ];

    public function get(string $path, callable $handler): void
    {
        $this->routes['GET'][] = ['pattern' => $path, 'handler' => $handler];
    }

    public function post(string $path, callable $handler): void
    {
        $comCsrf = static function (...$args) use ($handler): void {
            $token = (string) ($_POST['_token'] ?? '');

            if (!Csrf::valido($token)) {
                http_response_code(419);
                echo 'Sessão expirada, volte e tente novamente.';
                return;
            }

            $handler(...$args);
        };

        $this->routes['POST'][] = ['pattern' => $path, 'handler' => $comCsrf];
    }

    public function dispatch(string $method, string $uri): void
    {
        $path = parse_url($uri, PHP_URL_PATH) ?: '/';
        $path = rtrim($path, '/');
        if ($path === '') {
            $path = '/';
        }

        foreach ($this->routes[$method] ?? [] as $rota) {
            $params = $this->corresponde($rota['pattern'], $path);
            if ($params !== null) {
                ($rota['handler'])(...$params);
                return;
            }
        }

        http_response_code(404);
        echo '404 - Página não encontrada';
    }

    /**
     * Retorna os parâmetros capturados se o caminho bater com o padrão
     * (ex: "/periodos/{id}" casa com "/periodos/7" e retorna ["7"]),
     * ou null se não bater.
     *
     * @return list<string>|null
     */
    private function corresponde(string $pattern, string $path): ?array
    {
        $regex = preg_replace('#\{[a-zA-Z_]+\}#', '([^/]+)', rtrim($pattern, '/') ?: '/');
        $regex = '#^' . $regex . '$#';

        if (preg_match($regex, $path, $matches) !== 1) {
            return null;
        }

        array_shift($matches);

        return array_values($matches);
    }
}
