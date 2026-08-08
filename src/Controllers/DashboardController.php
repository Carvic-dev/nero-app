<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Flash;
use App\Core\View;
use App\Models\Avaliacao;
use App\Models\Curso;
use App\Models\Disciplina;
use App\Models\Periodo;
use App\Models\Profile;
use App\Services\Boletim;

final class DashboardController
{
    private const MESES = [
        'Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho',
        'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro',
    ];

    public function index(): void
    {
        $userId = (int) Auth::id();
        $curso = Curso::findByUserId($userId);

        if ($curso === null) {
            Flash::set('erro', 'Cadastre seu curso pra começar.');
            header('Location: /curso');
            return;
        }

        $profile = Profile::findByUserId($userId);
        $periodos = Periodo::allForCurso((int) $curso['id']);

        $periodoAtual = null;
        foreach ($periodos as $periodo) {
            if ((int) $periodo['numero'] === (int) $curso['periodo_atual']) {
                $periodoAtual = $periodo;
                break;
            }
        }

        $disciplinasAtuais = $periodoAtual !== null
            ? Disciplina::allForPeriodo((int) $periodoAtual['id'])
            : [];

        $disciplinasAtuais = array_map(
            static fn (array $disciplina) => $disciplina + ['status' => Boletim::status($disciplina)],
            $disciplinasAtuais
        );

        $notasLancadasPeriodoAtual = 0;
        $avaliacoesPeriodoAtual = 0;

        foreach ($disciplinasAtuais as $disciplina) {
            $notasLancadasPeriodoAtual += $disciplina['status']['quantidade_avaliacoes'];
            $avaliacoesPeriodoAtual += $disciplina['status']['total_avaliacoes'];
        }

        $todasDisciplinas = Disciplina::allForCurso((int) $curso['id']);
        $medias = [];
        $emRisco = 0;
        $pendentes = 0;

        foreach ($todasDisciplinas as $disciplina) {
            $status = Boletim::status($disciplina);

            if ($status['media'] !== null) {
                $medias[] = $status['media'];
            }

            if ($status['situacao'] === 'risco') {
                $emRisco++;
            }

            if ($status['situacao'] === 'reprovado') {
                $pendentes++;
            }
        }

        $mediaGeral = count($medias) > 0 ? array_sum($medias) / count($medias) : null;
        $progressoPercentual = (int) round(((int) $curso['periodo_atual'] / max((int) $curso['qtd_periodos'], 1)) * 100);

        $compromissosPorDia = [];
        foreach (Avaliacao::doMesForCurso((int) $curso['id'], date('Y-m')) as $avaliacao) {
            $dia = (int) date('j', strtotime($avaliacao['data_avaliacao']));
            $compromissosPorDia[$dia][] = [
                'nome' => $avaliacao['nome'],
                'disciplina' => $avaliacao['disciplina_nome'],
            ];
        }

        View::render('dashboard/mostrar', [
            'titulo' => 'Início',
            'curso' => $curso,
            'profile' => $profile,
            'periodoAtual' => $periodoAtual,
            'disciplinasAtuais' => $disciplinasAtuais,
            'notasLancadasPeriodoAtual' => $notasLancadasPeriodoAtual,
            'avaliacoesPeriodoAtual' => $avaliacoesPeriodoAtual,
            'mediaGeral' => $mediaGeral,
            'totalDisciplinas' => count($todasDisciplinas),
            'disciplinasComNota' => count($medias),
            'emRisco' => $emRisco,
            'pendentes' => $pendentes,
            'progressoPercentual' => $progressoPercentual,
            'proximasAvaliacoes' => Avaliacao::proximasForCurso((int) $curso['id']),
            'compromissosPorDia' => $compromissosPorDia,
            'mesAtualNome' => self::MESES[(int) date('n') - 1] . ' de ' . date('Y'),
            'diasNoMesAtual' => (int) date('t'),
            'primeiroDiaSemanaMesAtual' => (int) date('w', strtotime(date('Y-m') . '-01')),
            'diaAtual' => (int) date('j'),
        ]);
    }
}
