<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Flash;
use App\Core\View;
use App\Models\Curso;
use App\Models\Disciplina;
use App\Models\Periodo;

final class PeriodoController
{
    public function index(): void
    {
        $userId = (int) Auth::id();
        $curso = Curso::findByUserId($userId);

        if ($curso === null) {
            Flash::set('erro', 'Cadastre seu curso pra começar.');
            header('Location: /curso');
            return;
        }

        $periodos = Periodo::allForCurso((int) $curso['id']);

        $periodos = array_map(
            static fn (array $periodo) => $periodo + [
                'qtd_disciplinas' => count(Disciplina::allForPeriodo((int) $periodo['id'])),
            ],
            $periodos
        );

        View::render('periodos/index', [
            'titulo' => 'Períodos',
            'curso' => $curso,
            'periodos' => $periodos,
        ]);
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
            'titulo' => $periodo['numero'] . 'º Período',
            'periodo' => $periodo,
            'disciplinas' => $disciplinas,
        ]);
    }
}
