<?php

declare(strict_types=1);

use App\Controllers\AuthController;
use App\Controllers\AvaliacaoController;
use App\Controllers\CursoLivreController;
use App\Controllers\DisciplinaController;
use App\Controllers\PerfilController;
use App\Controllers\PeriodoController;
use App\Core\Auth;
use App\Core\Router;
use Dotenv\Dotenv;

// Ao rodar com o servidor embutido (`php -S`), deixa arquivos estáticos
// (css, js, uploads) serem servidos diretamente em vez de passar pelo router.
if (PHP_SAPI === 'cli-server') {
    $arquivo = __DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if (is_file($arquivo)) {
        return false;
    }
}

require_once __DIR__ . '/../vendor/autoload.php';

$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->safeLoad();

session_start();

$router = new Router();

$protegido = static fn (callable $handler): callable => static function (...$args) use ($handler): void {
    Auth::requireLogin();
    $handler(...$args);
};

$auth = new AuthController();
$perfil = new PerfilController();
$periodo = new PeriodoController();
$disciplina = new DisciplinaController();
$avaliacao = new AvaliacaoController();
$cursoLivre = new CursoLivreController();

$router->get('/', fn () => header('Location: /periodos'));

$router->get('/login', [$auth, 'mostrarLogin']);
$router->post('/login', [$auth, 'login']);
$router->get('/registro', [$auth, 'mostrarRegistro']);
$router->post('/registro', [$auth, 'registrar']);
$router->post('/logout', [$auth, 'logout']);
$router->get('/logout', [$auth, 'logout']);

$router->get('/perfil', $protegido([$perfil, 'mostrar']));
$router->post('/perfil', $protegido([$perfil, 'atualizar']));

$router->get('/periodos', $protegido([$periodo, 'index']));
$router->get('/periodos/novo', $protegido([$periodo, 'novo']));
$router->post('/periodos', $protegido([$periodo, 'criar']));
$router->get('/periodos/{id}', $protegido([$periodo, 'mostrar']));
$router->get('/periodos/{id}/editar', $protegido([$periodo, 'editar']));
$router->post('/periodos/{id}/editar', $protegido([$periodo, 'atualizar']));
$router->post('/periodos/{id}/excluir', $protegido([$periodo, 'excluir']));

$router->get('/periodos/{periodoId}/disciplinas/novo', $protegido([$disciplina, 'novo']));
$router->post('/periodos/{periodoId}/disciplinas', $protegido([$disciplina, 'criar']));
$router->get('/disciplinas/{id}', $protegido([$disciplina, 'mostrar']));
$router->get('/disciplinas/{id}/editar', $protegido([$disciplina, 'editar']));
$router->post('/disciplinas/{id}/editar', $protegido([$disciplina, 'atualizar']));
$router->post('/disciplinas/{id}/excluir', $protegido([$disciplina, 'excluir']));

$router->post('/disciplinas/{disciplinaId}/avaliacoes', $protegido([$avaliacao, 'criar']));
$router->post('/avaliacoes/{id}/excluir', $protegido([$avaliacao, 'excluir']));

$router->get('/cursos-livres', $protegido([$cursoLivre, 'index']));
$router->get('/cursos-livres/novo', $protegido([$cursoLivre, 'novo']));
$router->post('/cursos-livres', $protegido([$cursoLivre, 'criar']));
$router->get('/cursos-livres/{id}/editar', $protegido([$cursoLivre, 'editar']));
$router->post('/cursos-livres/{id}/editar', $protegido([$cursoLivre, 'atualizar']));
$router->post('/cursos-livres/{id}/excluir', $protegido([$cursoLivre, 'excluir']));

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
