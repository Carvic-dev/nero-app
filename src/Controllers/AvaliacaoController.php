<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\CalendarLink;
use App\Core\Flash;
use App\Core\View;
use App\Models\Avaliacao;
use App\Models\Disciplina;

final class AvaliacaoController
{
    public function criar(string $disciplinaId): void
    {
        $disciplina = Disciplina::findForUser((int) $disciplinaId, (int) Auth::id());

        if ($disciplina === null) {
            http_response_code(404);
            echo 'Disciplina não encontrada.';
            return;
        }

        $nome = trim((string) ($_POST['nome'] ?? ''));
        $nota = trim((string) ($_POST['nota'] ?? ''));
        $peso = trim((string) ($_POST['peso'] ?? ''));
        $data = trim((string) ($_POST['data_avaliacao'] ?? ''));

        if ($nome === '' || ($nota !== '' && !self::notaValida($nota))) {
            Flash::set('erro', 'Informe o nome da avaliação e, se já tiver, uma nota válida (entre 0 e 10).');
            header('Location: /disciplinas/' . $disciplinaId);
            return;
        }

        $pesoValor = $peso !== '' && is_numeric($peso) ? (float) $peso : 1.0;

        if ($pesoValor <= 0) {
            Flash::set('erro', 'O peso deve ser maior que zero.');
            header('Location: /disciplinas/' . $disciplinaId);
            return;
        }

        Avaliacao::create(
            (int) $disciplinaId,
            $nome,
            $nota !== '' ? (float) $nota : null,
            $pesoValor,
            $data !== '' ? $data : null
        );

        header('Location: /disciplinas/' . $disciplinaId);
    }

    public function editar(string $id): void
    {
        $avaliacao = Avaliacao::findForUser((int) $id, (int) Auth::id());

        if ($avaliacao === null) {
            http_response_code(404);
            echo 'Avaliação não encontrada.';
            return;
        }

        $disciplina = Disciplina::findForUser((int) $avaliacao['disciplina_id'], (int) Auth::id());

        View::render('avaliacoes/editar', [
            'titulo' => 'Editar avaliação',
            'avaliacao' => $avaliacao,
            'disciplina' => $disciplina,
        ]);
    }

    public function atualizar(string $id): void
    {
        $avaliacao = Avaliacao::findForUser((int) $id, (int) Auth::id());

        if ($avaliacao === null) {
            http_response_code(404);
            echo 'Avaliação não encontrada.';
            return;
        }

        $nome = trim((string) ($_POST['nome'] ?? ''));
        $nota = trim((string) ($_POST['nota'] ?? ''));
        $peso = trim((string) ($_POST['peso'] ?? ''));
        $data = trim((string) ($_POST['data_avaliacao'] ?? ''));

        if ($nome === '' || ($nota !== '' && !self::notaValida($nota))) {
            Flash::set('erro', 'Informe o nome da avaliação e, se já tiver, uma nota válida (entre 0 e 10).');
            header('Location: /avaliacoes/' . $id . '/editar');
            return;
        }

        $pesoValor = $peso !== '' && is_numeric($peso) ? (float) $peso : 1.0;

        if ($pesoValor <= 0) {
            Flash::set('erro', 'O peso deve ser maior que zero.');
            header('Location: /avaliacoes/' . $id . '/editar');
            return;
        }

        Avaliacao::update(
            (int) $id,
            $nome,
            $nota !== '' ? (float) $nota : null,
            $pesoValor,
            $data !== '' ? $data : null
        );

        Flash::set('sucesso', 'Avaliação atualizada.');
        header('Location: /disciplinas/' . $avaliacao['disciplina_id']);
    }

    public function excluir(string $id): void
    {
        $avaliacao = Avaliacao::findForUser((int) $id, (int) Auth::id());

        if ($avaliacao === null) {
            http_response_code(404);
            echo 'Avaliação não encontrada.';
            return;
        }

        Avaliacao::delete((int) $id);
        header('Location: /disciplinas/' . $avaliacao['disciplina_id']);
    }

    public function ics(string $id): void
    {
        $avaliacao = Avaliacao::findForUser((int) $id, (int) Auth::id());

        if ($avaliacao === null || empty($avaliacao['data_avaliacao'])) {
            http_response_code(404);
            echo 'Avaliação não encontrada ou sem data.';
            return;
        }

        $disciplina = Disciplina::findForUser((int) $avaliacao['disciplina_id'], (int) Auth::id());

        $conteudo = CalendarLink::ics(
            $avaliacao['nome'],
            $disciplina['nome'] ?? '',
            $avaliacao['data_avaliacao'],
            (int) $avaliacao['id']
        );

        header('Content-Type: text/calendar; charset=utf-8');
        header('Content-Disposition: attachment; filename="avaliacao-' . (int) $avaliacao['id'] . '.ics"');
        echo $conteudo;
    }

    private static function notaValida(string $nota): bool
    {
        return is_numeric($nota) && (float) $nota >= 0 && (float) $nota <= 10;
    }
}
