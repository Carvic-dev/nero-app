<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Flash;
use App\Core\View;
use App\Models\Curso;
use App\Models\Disciplina;
use App\Services\Boletim;

final class HistoricoController
{
    public function index(): void
    {
        $curso = Curso::findByUserId((int) Auth::id());

        if ($curso === null) {
            Flash::set('erro', 'Cadastre seu curso pra começar.');
            header('Location: /curso');
            return;
        }

        $disciplinas = Disciplina::allForCurso((int) $curso['id']);

        $porPeriodo = [];
        foreach ($disciplinas as $disciplina) {
            $numero = (int) $disciplina['periodo_numero'];
            $porPeriodo[$numero][] = $disciplina + ['status' => Boletim::status($disciplina)];
        }

        ksort($porPeriodo);

        View::render('historico/mostrar', [
            'titulo' => 'Histórico',
            'curso' => $curso,
            'porPeriodo' => $porPeriodo,
        ]);
    }
}
