<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Flash;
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

        if ($nome === '' || $nota === '' || !is_numeric($nota)) {
            Flash::set('erro', 'Informe o nome e a nota da avaliação.');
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
            (float) $nota,
            $pesoValor,
            $data !== '' ? $data : null
        );

        header('Location: /disciplinas/' . $disciplinaId);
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
}
