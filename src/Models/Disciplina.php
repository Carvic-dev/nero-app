<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class Disciplina
{
    public static function allForPeriodo(int $periodoId): array
    {
        $stmt = Database::connection()->prepare(
            'select * from disciplinas where periodo_id = :periodo_id order by nome'
        );
        $stmt->execute(['periodo_id' => $periodoId]);

        return $stmt->fetchAll();
    }

    /**
     * Todas as disciplinas do curso (todos os períodos), usada pra
     * calcular a média geral no dashboard.
     */
    public static function allForCurso(int $cursoId): array
    {
        $stmt = Database::connection()->prepare(
            'select d.*, p.numero as periodo_numero from disciplinas d
             inner join periodos p on p.id = d.periodo_id
             where p.curso_id = :curso_id
             order by p.numero, d.nome'
        );
        $stmt->execute(['curso_id' => $cursoId]);

        return $stmt->fetchAll();
    }

    /**
     * Busca a disciplina garantindo que ela pertence a um período do usuário.
     */
    public static function findForUser(int $id, int $userId): ?array
    {
        $stmt = Database::connection()->prepare(
            'select d.* from disciplinas d
             inner join periodos p on p.id = d.periodo_id
             inner join cursos c on c.id = p.curso_id
             where d.id = :id and c.user_id = :user_id'
        );
        $stmt->execute(['id' => $id, 'user_id' => $userId]);
        $disciplina = $stmt->fetch();

        return $disciplina ?: null;
    }

    public static function create(
        int $periodoId,
        string $nome,
        ?int $cargaHoraria,
        bool $usaPeso,
        float $notaMinima,
        ?int $qtdAvaliacoesPrevistas,
        ?float $pesoPrevistoTotal,
        ?float $notaFinalPiso = null
    ): int {
        $stmt = Database::connection()->prepare(
            'insert into disciplinas
                (periodo_id, nome, carga_horaria, usa_peso, nota_minima, qtd_avaliacoes_previstas, peso_previsto_total, nota_final_piso)
             values
                (:periodo_id, :nome, :carga_horaria, :usa_peso, :nota_minima, :qtd_avaliacoes_previstas, :peso_previsto_total, :nota_final_piso)
             returning id'
        );
        $stmt->execute([
            'periodo_id' => $periodoId,
            'nome' => $nome,
            'carga_horaria' => $cargaHoraria,
            'usa_peso' => $usaPeso ? 'true' : 'false',
            'nota_minima' => $notaMinima,
            'qtd_avaliacoes_previstas' => $qtdAvaliacoesPrevistas,
            'peso_previsto_total' => $pesoPrevistoTotal,
            'nota_final_piso' => $notaFinalPiso,
        ]);

        return (int) $stmt->fetchColumn();
    }

    public static function update(
        int $id,
        string $nome,
        ?int $cargaHoraria,
        bool $usaPeso,
        float $notaMinima,
        ?int $qtdAvaliacoesPrevistas,
        ?float $pesoPrevistoTotal,
        ?float $notaFinalPiso = null
    ): void {
        $stmt = Database::connection()->prepare(
            'update disciplinas set
                nome = :nome,
                carga_horaria = :carga_horaria,
                usa_peso = :usa_peso,
                nota_minima = :nota_minima,
                qtd_avaliacoes_previstas = :qtd_avaliacoes_previstas,
                peso_previsto_total = :peso_previsto_total,
                nota_final_piso = :nota_final_piso
             where id = :id'
        );
        $stmt->execute([
            'id' => $id,
            'nome' => $nome,
            'carga_horaria' => $cargaHoraria,
            'usa_peso' => $usaPeso ? 'true' : 'false',
            'nota_minima' => $notaMinima,
            'qtd_avaliacoes_previstas' => $qtdAvaliacoesPrevistas,
            'peso_previsto_total' => $pesoPrevistoTotal,
            'nota_final_piso' => $notaFinalPiso,
        ]);
    }

    public static function delete(int $id): void
    {
        $stmt = Database::connection()->prepare('delete from disciplinas where id = :id');
        $stmt->execute(['id' => $id]);
    }
}
