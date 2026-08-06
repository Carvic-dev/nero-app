<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use RuntimeException;
use Throwable;

final class Curso
{
    public static function findByUserId(int $userId): ?array
    {
        $stmt = Database::connection()->prepare(
            'select * from cursos where user_id = :user_id'
        );
        $stmt->execute(['user_id' => $userId]);
        $curso = $stmt->fetch();

        return $curso ?: null;
    }

    public static function create(
        int $userId,
        string $nomeCurso,
        ?string $nomeInstituicao,
        int $qtdPeriodos,
        int $periodoAtual,
        float $notaMinimaPadrao
    ): int {
        $pdo = Database::connection();
        $pdo->beginTransaction();

        try {
            $stmt = $pdo->prepare(
                'insert into cursos (user_id, nome_curso, nome_instituicao, qtd_periodos, periodo_atual, nota_minima_padrao)
                 values (:user_id, :nome_curso, :nome_instituicao, :qtd_periodos, :periodo_atual, :nota_minima_padrao)
                 returning id'
            );
            $stmt->execute([
                'user_id' => $userId,
                'nome_curso' => $nomeCurso,
                'nome_instituicao' => $nomeInstituicao,
                'qtd_periodos' => $qtdPeriodos,
                'periodo_atual' => $periodoAtual,
                'nota_minima_padrao' => $notaMinimaPadrao,
            ]);
            $cursoId = (int) $stmt->fetchColumn();

            self::criarPeriodosFaltantes($cursoId, 1, $qtdPeriodos);

            $pdo->commit();

            return $cursoId;
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    /**
     * @throws RuntimeException quando reduzir qtd_periodos apagaria um período com disciplina cadastrada
     */
    public static function update(
        int $id,
        int $userId,
        string $nomeCurso,
        ?string $nomeInstituicao,
        int $qtdPeriodos,
        int $periodoAtual,
        float $notaMinimaPadrao
    ): void {
        $pdo = Database::connection();
        $pdo->beginTransaction();

        try {
            $atual = self::findByUserId($userId);
            $qtdAnterior = $atual !== null ? (int) $atual['qtd_periodos'] : 0;

            if ($qtdPeriodos < $qtdAnterior) {
                self::removerPeriodosExcedentes($id, $qtdPeriodos);
            } elseif ($qtdPeriodos > $qtdAnterior) {
                self::criarPeriodosFaltantes($id, $qtdAnterior + 1, $qtdPeriodos);
            }

            $stmt = $pdo->prepare(
                'update cursos set
                    nome_curso = :nome_curso,
                    nome_instituicao = :nome_instituicao,
                    qtd_periodos = :qtd_periodos,
                    periodo_atual = :periodo_atual,
                    nota_minima_padrao = :nota_minima_padrao
                 where id = :id and user_id = :user_id'
            );
            $stmt->execute([
                'id' => $id,
                'user_id' => $userId,
                'nome_curso' => $nomeCurso,
                'nome_instituicao' => $nomeInstituicao,
                'qtd_periodos' => $qtdPeriodos,
                'periodo_atual' => $periodoAtual,
                'nota_minima_padrao' => $notaMinimaPadrao,
            ]);

            $pdo->commit();
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    private static function criarPeriodosFaltantes(int $cursoId, int $de, int $ate): void
    {
        $stmt = Database::connection()->prepare(
            'insert into periodos (curso_id, numero) values (:curso_id, :numero)
             on conflict (curso_id, numero) do nothing'
        );

        for ($numero = $de; $numero <= $ate; $numero++) {
            $stmt->execute(['curso_id' => $cursoId, 'numero' => $numero]);
        }
    }

    private static function removerPeriodosExcedentes(int $cursoId, int $novoTotal): void
    {
        $pdo = Database::connection();

        $stmt = $pdo->prepare(
            'select count(*) from disciplinas d
             inner join periodos p on p.id = d.periodo_id
             where p.curso_id = :curso_id and p.numero > :novo_total'
        );
        $stmt->execute(['curso_id' => $cursoId, 'novo_total' => $novoTotal]);

        if ((int) $stmt->fetchColumn() > 0) {
            throw new RuntimeException(
                'Não é possível reduzir a quantidade de períodos: há disciplinas cadastradas em períodos além do novo total.'
            );
        }

        $stmt = $pdo->prepare('delete from periodos where curso_id = :curso_id and numero > :novo_total');
        $stmt->execute(['curso_id' => $cursoId, 'novo_total' => $novoTotal]);
    }
}
