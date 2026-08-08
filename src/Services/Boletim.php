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
        $notaFinalPiso = $disciplina['nota_final_piso'] !== null ? (float) $disciplina['nota_final_piso'] : null;

        [$normais, $reposicoes, $notaFinalAvaliacao] = self::separarAvaliacoes($avaliacoes);
        $normais = self::aplicarReposicoes($normais, $reposicoes);

        $somaNotaPeso = 0.0;
        $somaPeso = 0.0;
        $quantidadeLancadas = 0;

        foreach ($normais as $avaliacao) {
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

        $usouNotaFinal = $notaFinalAvaliacao !== null && $media !== null;
        $resultadoFinal = $usouNotaFinal
            ? ($media + (float) $notaFinalAvaliacao['nota']) / 2
            : $media;

        $elegivelProvaFinal = $completa
            && !$usouNotaFinal
            && $notaFinalPiso !== null
            && $media !== null
            && $media < $notaMinima
            && $media >= $notaFinalPiso;

        return [
            'media' => $resultadoFinal,
            'media_sem_final' => $media,
            'usou_nota_final' => $usouNotaFinal,
            'elegivel_prova_final' => $elegivelProvaFinal,
            'nota_final_necessaria' => $elegivelProvaFinal ? max(0.0, 2 * $notaMinima - $media) : null,
            'nota_minima' => $notaMinima,
            'necessaria_restante' => $necessariaRestante,
            'quantidade_avaliacoes' => $quantidadeLancadas,
            'total_avaliacoes' => count($avaliacoes),
            ...self::classificar($resultadoFinal, $notaMinima, $necessariaRestante, $completa, $quantidadeLancadas > 0, $elegivelProvaFinal),
        ];
    }

    /**
     * Separa as avaliações lançadas (com nota) em três grupos: normais,
     * reposições (substituem a menor nota normal) e a nota final (combina
     * com a média em vez de entrar na conta como uma avaliação comum).
     *
     * @return array{0: list<array>, 1: list<array>, 2: array|null}
     */
    private static function separarAvaliacoes(array $avaliacoes): array
    {
        $normais = [];
        $reposicoes = [];
        $notaFinal = null;

        foreach ($avaliacoes as $avaliacao) {
            if ($avaliacao['nota'] === null) {
                continue;
            }

            $nome = mb_strtolower(trim($avaliacao['nome']), 'UTF-8');

            if (str_starts_with($nome, 'nota final')) {
                $notaFinal = $avaliacao;
                continue;
            }

            if (str_starts_with($nome, 'reposição') || str_starts_with($nome, 'reposicao')) {
                $reposicoes[] = $avaliacao;
                continue;
            }

            $normais[] = $avaliacao;
        }

        return [$normais, $reposicoes, $notaFinal];
    }

    /**
     * Cada reposição substitui a avaliação normal de menor nota (se houver
     * uma pra substituir); senão, entra como uma avaliação a mais.
     *
     * @param list<array> $normais
     * @param list<array> $reposicoes
     * @return list<array>
     */
    private static function aplicarReposicoes(array $normais, array $reposicoes): array
    {
        foreach ($reposicoes as $reposicao) {
            if (count($normais) > 0) {
                $indiceMenor = 0;

                foreach ($normais as $indice => $normal) {
                    if ((float) $normal['nota'] < (float) $normais[$indiceMenor]['nota']) {
                        $indiceMenor = $indice;
                    }
                }

                array_splice($normais, $indiceMenor, 1);
            }

            $normais[] = $reposicao;
        }

        return $normais;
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
        bool $temAvaliacoes,
        bool $elegivelProvaFinal = false
    ): array {
        if (!$temAvaliacoes) {
            return ['situacao' => 'sem_notas', 'rotulo' => 'Sem notas', 'classe' => 'aviso'];
        }

        if ($completa) {
            if ($media >= $notaMinima) {
                return ['situacao' => 'aprovado', 'rotulo' => 'Aprovado', 'classe' => 'sucesso'];
            }

            if ($elegivelProvaFinal) {
                return ['situacao' => 'recuperacao', 'rotulo' => 'Prova final', 'classe' => 'aviso'];
            }

            return ['situacao' => 'reprovado', 'rotulo' => 'Pendente', 'classe' => 'perigo'];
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
