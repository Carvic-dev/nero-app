<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Flash;
use App\Core\View;
use App\Models\Avaliacao;
use App\Models\Disciplina;
use App\Models\Periodo;
use App\Services\Boletim;

final class DisciplinaController
{
    public function novo(string $periodoId): void
    {
        $periodo = Periodo::find((int) $periodoId, (int) Auth::id());

        if ($periodo === null) {
            http_response_code(404);
            echo 'Período não encontrado.';
            return;
        }

        View::render('disciplinas/novo', [
            'titulo' => 'Nova disciplina',
            'periodo' => $periodo,
        ]);
    }

    public function criar(string $periodoId): void
    {
        $periodo = Periodo::find((int) $periodoId, (int) Auth::id());

        if ($periodo === null) {
            http_response_code(404);
            echo 'Período não encontrado.';
            return;
        }

        $nome = trim((string) ($_POST['nome'] ?? ''));

        if ($nome === '') {
            Flash::set('erro', 'Informe um nome para a disciplina.');
            header('Location: /periodos/' . $periodoId . '/disciplinas/novo');
            return;
        }

        $id = Disciplina::create(
            (int) $periodoId,
            $nome,
            $this->intOpcional('carga_horaria'),
            isset($_POST['usa_peso']),
            $this->floatOuPadrao('nota_minima', (float) $periodo['nota_minima_padrao']),
            $this->intOpcional('qtd_avaliacoes_previstas'),
            $this->floatOpcional('peso_previsto_total'),
            $this->floatOpcional('nota_final_piso')
        );

        header('Location: /disciplinas/' . $id);
    }

    public function mostrar(string $id): void
    {
        $disciplina = Disciplina::findForUser((int) $id, (int) Auth::id());

        if ($disciplina === null) {
            http_response_code(404);
            echo 'Disciplina não encontrada.';
            return;
        }

        $avaliacoes = Avaliacao::allForDisciplina((int) $id);
        $status = Boletim::status($disciplina);

        View::render('disciplinas/mostrar', [
            'titulo' => $disciplina['nome'],
            'disciplina' => $disciplina,
            'avaliacoes' => $avaliacoes,
            'status' => $status,
        ]);
    }

    public function editar(string $id): void
    {
        $disciplina = Disciplina::findForUser((int) $id, (int) Auth::id());

        if ($disciplina === null) {
            http_response_code(404);
            echo 'Disciplina não encontrada.';
            return;
        }

        View::render('disciplinas/editar', [
            'titulo' => 'Editar disciplina',
            'disciplina' => $disciplina,
        ]);
    }

    public function atualizar(string $id): void
    {
        $disciplina = Disciplina::findForUser((int) $id, (int) Auth::id());

        if ($disciplina === null) {
            http_response_code(404);
            echo 'Disciplina não encontrada.';
            return;
        }

        $nome = trim((string) ($_POST['nome'] ?? ''));

        if ($nome === '') {
            Flash::set('erro', 'Informe um nome para a disciplina.');
            header('Location: /disciplinas/' . $id . '/editar');
            return;
        }

        Disciplina::update(
            (int) $id,
            $nome,
            $this->intOpcional('carga_horaria'),
            isset($_POST['usa_peso']),
            $this->floatOuPadrao('nota_minima', 6.0),
            $this->intOpcional('qtd_avaliacoes_previstas'),
            $this->floatOpcional('peso_previsto_total'),
            $this->floatOpcional('nota_final_piso')
        );

        header('Location: /disciplinas/' . $id);
    }

    public function excluir(string $id): void
    {
        $disciplina = Disciplina::findForUser((int) $id, (int) Auth::id());

        if ($disciplina === null) {
            http_response_code(404);
            echo 'Disciplina não encontrada.';
            return;
        }

        $periodoId = $disciplina['periodo_id'];
        Disciplina::delete((int) $id);
        header('Location: /periodos/' . $periodoId);
    }

    private function intOpcional(string $campo): ?int
    {
        $valor = trim((string) ($_POST[$campo] ?? ''));

        return $valor !== '' ? (int) $valor : null;
    }

    private function floatOpcional(string $campo): ?float
    {
        $valor = trim((string) ($_POST[$campo] ?? ''));

        return $valor !== '' ? (float) $valor : null;
    }

    private function floatOuPadrao(string $campo, float $padrao): float
    {
        $valor = trim((string) ($_POST[$campo] ?? ''));

        return $valor !== '' ? (float) $valor : $padrao;
    }
}
