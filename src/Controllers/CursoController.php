<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Flash;
use App\Core\View;
use App\Models\Curso;
use RuntimeException;

final class CursoController
{
    public function mostrar(): void
    {
        $curso = Curso::findByUserId((int) Auth::id());

        View::render('curso/mostrar', [
            'titulo' => $curso === null ? 'Cadastrar curso' : 'Meu curso',
            'curso' => $curso,
        ]);
    }

    public function salvar(): void
    {
        $userId = (int) Auth::id();
        $curso = Curso::findByUserId($userId);

        $nomeCurso = trim((string) ($_POST['nome_curso'] ?? ''));
        $nomeInstituicao = trim((string) ($_POST['nome_instituicao'] ?? '')) ?: null;
        $qtdPeriodos = (int) ($_POST['qtd_periodos'] ?? 0);
        $periodoAtual = (int) ($_POST['periodo_atual'] ?? 0);
        $notaMinimaPadraoStr = trim((string) ($_POST['nota_minima_padrao'] ?? ''));
        $notaMinimaPadrao = $notaMinimaPadraoStr !== '' ? (float) $notaMinimaPadraoStr : 6.0;

        if ($nomeCurso === '') {
            Flash::set('erro', 'Informe o nome do curso.');
            header('Location: /curso');
            return;
        }

        if ($qtdPeriodos < 1) {
            Flash::set('erro', 'Informe quantos períodos o curso tem.');
            header('Location: /curso');
            return;
        }

        if ($periodoAtual < 1 || $periodoAtual > $qtdPeriodos) {
            Flash::set('erro', 'O período atual precisa estar entre 1 e a quantidade total de períodos.');
            header('Location: /curso');
            return;
        }

        if ($notaMinimaPadrao <= 0 || $notaMinimaPadrao > 10) {
            Flash::set('erro', 'A nota mínima padrão precisa estar entre 0 e 10.');
            header('Location: /curso');
            return;
        }

        try {
            if ($curso === null) {
                Curso::create($userId, $nomeCurso, $nomeInstituicao, $qtdPeriodos, $periodoAtual, $notaMinimaPadrao);
            } else {
                Curso::update((int) $curso['id'], $userId, $nomeCurso, $nomeInstituicao, $qtdPeriodos, $periodoAtual, $notaMinimaPadrao);
            }
        } catch (RuntimeException $e) {
            Flash::set('erro', $e->getMessage());
            header('Location: /curso');
            return;
        }

        Flash::set('sucesso', 'Curso salvo.');
        header('Location: /');
    }
}
