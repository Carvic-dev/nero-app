<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Flash;
use App\Core\View;
use App\Models\Curso;
use App\Models\CursoLivre;
use App\Models\Periodo;

final class CursoLivreController
{
    public function index(): void
    {
        View::render('cursos_livres/index', [
            'titulo' => 'Cursos livres',
            'cursos' => CursoLivre::allForUser((int) Auth::id()),
        ]);
    }

    public function novo(): void
    {
        View::render('cursos_livres/novo', [
            'titulo' => 'Novo curso livre',
            'periodos' => $this->periodosDoUsuario(),
        ]);
    }

    public function criar(): void
    {
        $nomeCurso = trim((string) ($_POST['nome_curso'] ?? ''));

        if ($nomeCurso === '') {
            Flash::set('erro', 'Informe o nome do curso.');
            header('Location: /cursos-livres/novo');
            return;
        }

        CursoLivre::create(
            (int) Auth::id(),
            $nomeCurso,
            $this->campoOpcional('disciplina_relacionada'),
            $this->intOpcional('carga_horaria'),
            $this->campoOpcional('data_realizacao'),
            $this->intOpcional('periodo_id')
        );

        header('Location: /cursos-livres');
    }

    public function editar(string $id): void
    {
        $curso = CursoLivre::find((int) $id, (int) Auth::id());

        if ($curso === null) {
            http_response_code(404);
            echo 'Curso livre não encontrado.';
            return;
        }

        View::render('cursos_livres/editar', [
            'titulo' => 'Editar curso livre',
            'curso' => $curso,
            'periodos' => $this->periodosDoUsuario(),
        ]);
    }

    public function atualizar(string $id): void
    {
        $curso = CursoLivre::find((int) $id, (int) Auth::id());

        if ($curso === null) {
            http_response_code(404);
            echo 'Curso livre não encontrado.';
            return;
        }

        $nomeCurso = trim((string) ($_POST['nome_curso'] ?? ''));

        if ($nomeCurso === '') {
            Flash::set('erro', 'Informe o nome do curso.');
            header('Location: /cursos-livres/' . $id . '/editar');
            return;
        }

        CursoLivre::update(
            (int) $id,
            (int) Auth::id(),
            $nomeCurso,
            $this->campoOpcional('disciplina_relacionada'),
            $this->intOpcional('carga_horaria'),
            $this->campoOpcional('data_realizacao'),
            $this->intOpcional('periodo_id')
        );

        header('Location: /cursos-livres');
    }

    public function excluir(string $id): void
    {
        CursoLivre::delete((int) $id, (int) Auth::id());
        header('Location: /cursos-livres');
    }

    private function campoOpcional(string $nome): ?string
    {
        $valor = trim((string) ($_POST[$nome] ?? ''));

        return $valor !== '' ? $valor : null;
    }

    private function intOpcional(string $campo): ?int
    {
        $valor = trim((string) ($_POST[$campo] ?? ''));

        return $valor !== '' ? (int) $valor : null;
    }

    private function periodosDoUsuario(): array
    {
        $curso = Curso::findByUserId((int) Auth::id());

        return $curso !== null ? Periodo::allForCurso((int) $curso['id']) : [];
    }
}
