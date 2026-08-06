<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Flash;
use App\Core\View;
use App\Models\Disciplina;
use App\Models\Periodo;

final class PeriodoController
{
    public function index(): void
    {
        $periodos = Periodo::allForUser((int) Auth::id());

        View::render('periodos/index', [
            'titulo' => 'Períodos',
            'periodos' => $periodos,
        ]);
    }

    public function novo(): void
    {
        View::render('periodos/novo', ['titulo' => 'Novo período']);
    }

    public function criar(): void
    {
        $nome = trim((string) ($_POST['nome'] ?? ''));

        if ($nome === '') {
            Flash::set('erro', 'Informe um nome para o período.');
            header('Location: /periodos/novo');
            return;
        }

        $id = Periodo::create(
            (int) Auth::id(),
            $nome,
            $this->campoOpcional('curso'),
            $this->campoOpcional('data_inicio'),
            $this->campoOpcional('data_fim')
        );

        header('Location: /periodos/' . $id);
    }

    public function mostrar(string $id): void
    {
        $periodo = Periodo::find((int) $id, (int) Auth::id());

        if ($periodo === null) {
            http_response_code(404);
            echo 'Período não encontrado.';
            return;
        }

        $disciplinas = Disciplina::allForPeriodo((int) $id);

        View::render('periodos/mostrar', [
            'titulo' => $periodo['nome'],
            'periodo' => $periodo,
            'disciplinas' => $disciplinas,
        ]);
    }

    public function editar(string $id): void
    {
        $periodo = Periodo::find((int) $id, (int) Auth::id());

        if ($periodo === null) {
            http_response_code(404);
            echo 'Período não encontrado.';
            return;
        }

        View::render('periodos/editar', [
            'titulo' => 'Editar período',
            'periodo' => $periodo,
        ]);
    }

    public function atualizar(string $id): void
    {
        $periodo = Periodo::find((int) $id, (int) Auth::id());

        if ($periodo === null) {
            http_response_code(404);
            echo 'Período não encontrado.';
            return;
        }

        $nome = trim((string) ($_POST['nome'] ?? ''));

        if ($nome === '') {
            Flash::set('erro', 'Informe um nome para o período.');
            header('Location: /periodos/' . $id . '/editar');
            return;
        }

        Periodo::update(
            (int) $id,
            (int) Auth::id(),
            $nome,
            $this->campoOpcional('curso'),
            $this->campoOpcional('data_inicio'),
            $this->campoOpcional('data_fim')
        );

        header('Location: /periodos/' . $id);
    }

    public function excluir(string $id): void
    {
        Periodo::delete((int) $id, (int) Auth::id());
        header('Location: /periodos');
    }

    private function campoOpcional(string $nome): ?string
    {
        $valor = trim((string) ($_POST[$nome] ?? ''));

        return $valor !== '' ? $valor : null;
    }
}
