<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Avaliacao;

/**
 * Regra de negócio do andamento de uma disciplina: calcula a média (com ou
 * sem peso, conforme disciplinas.usa_peso) e, quando a disciplina informa
 * quantas avaliações/peso total são esperados, quanto falta pra passar.
 */
final class Boletim
{
    private const NOTA_MAXIMA = 10.0;

    public static function status(array $disciplina): array
    {
        $avaliacoes = Avaliacao::allForDisciplina((int) $disciplina['id']);
        $usaPeso = (bool) $disciplina['usa_peso'];
        $notaMinima = (float) $disciplina['nota_minima'];

        $somaNotaPeso = 0.0;
        $somaPeso = 0.0;
        $quantidadeLancadas = 0;

        foreach ($avaliacoes as $avaliacao) {
            if ($avaliacao['nota'] === null) {
                continue;
            }

            $peso = $usaPeso ? (float) $avaliacao['peso'] : 1.0;
            $somaNotaPeso += (float) $avaliacao['nota'] * $peso;
            $somaPeso += $peso;
            $quantidadeLancadas++;
        }

        $media = $somaPeso > 0 ? $somaNotaPeso / $somaPeso : null;

        [$necessariaRestante, $unidadesRestantes] = self::calcularRestante(
            $disciplina,
            $usaPeso,
            $notaMinima,
            $somaNotaPeso,
            $somaPeso,
            $quantidadeLancadas
        );

        $completa = $unidadesRestantes !== null && $unidadesRestantes <= 0;

        return [
            'media' => $media,
            'nota_minima' => $notaMinima,
            'necessaria_restante' => $necessariaRestante,
            'quantidade_avaliacoes' => $quantidadeLancadas,
            'total_avaliacoes' => count($avaliacoes),
            ...self::classificar($media, $notaMinima, $necessariaRestante, $completa, $quantidadeLancadas > 0),
        ];
    }

    /**
     * @return array{0: float|null, 1: float|null} [nota necessária nas restantes, quantidade/peso restante]
     */
    private static function calcularRestante(
        array $disciplina,
        bool $usaPeso,
        float $notaMinima,
        float $somaNotaPeso,
        float $somaPeso,
        int $quantidadeFeitas
    ): array {
        if ($usaPeso) {
            $pesoPrevistoTotal = $disciplina['peso_previsto_total'] !== null
                ? (float) $disciplina['peso_previsto_total']
                : null;

            if ($pesoPrevistoTotal === null) {
                return [null, null];
            }

            $pesoRestante = $pesoPrevistoTotal - $somaPeso;

            if ($pesoRestante <= 0) {
                return [null, $pesoRestante];
            }

            $necessaria = ($notaMinima * $pesoPrevistoTotal - $somaNotaPeso) / $pesoRestante;

            return [$necessaria, $pesoRestante];
        }

        $qtdPrevista = $disciplina['qtd_avaliacoes_previstas'] !== null
            ? (int) $disciplina['qtd_avaliacoes_previstas']
            : null;

        if ($qtdPrevista === null) {
            return [null, null];
        }

        $restantes = $qtdPrevista - $quantidadeFeitas;

        if ($restantes <= 0) {
            return [null, (float) $restantes];
        }

        $necessaria = ($notaMinima * $qtdPrevista - $somaNotaPeso) / $restantes;

        return [$necessaria, (float) $restantes];
    }

    private static function classificar(
        ?float $media,
        float $notaMinima,
        ?float $necessariaRestante,
        bool $completa,
        bool $temAvaliacoes
    ): array {
        if (!$temAvaliacoes) {
            return ['situacao' => 'sem_notas', 'rotulo' => 'Sem notas', 'classe' => 'aviso'];
        }

        if ($completa) {
            return $media >= $notaMinima
                ? ['situacao' => 'aprovado', 'rotulo' => 'Aprovado', 'classe' => 'sucesso']
                : ['situacao' => 'reprovado', 'rotulo' => 'Pendente', 'classe' => 'perigo'];
        }

        if ($media >= $notaMinima) {
            return ['situacao' => 'em_dia', 'rotulo' => 'Em dia', 'classe' => 'sucesso'];
        }

        if ($necessariaRestante !== null && $necessariaRestante > self::NOTA_MAXIMA) {
            return ['situacao' => 'risco', 'rotulo' => 'Em risco', 'classe' => 'perigo'];
        }

        return ['situacao' => 'em_andamento', 'rotulo' => 'Em andamento', 'classe' => 'aviso'];
    }
}
