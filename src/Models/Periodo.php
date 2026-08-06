<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class Periodo
{
    public static function allForCurso(int $cursoId): array
    {
        $stmt = Database::connection()->prepare(
            'select * from periodos where curso_id = :curso_id order by numero'
        );
        $stmt->execute(['curso_id' => $cursoId]);

        return $stmt->fetchAll();
    }

    /**
     * Busca o período garantindo que ele pertence ao curso do usuário
     * informado. Já traz junto os dados do curso (nome, instituição,
     * período atual) pra evitar uma segunda consulta nas telas.
     */
    public static function find(int $id, int $userId): ?array
    {
        $stmt = Database::connection()->prepare(
            'select p.*, c.nome_curso, c.nome_instituicao, c.periodo_atual, c.nota_minima_padrao
             from periodos p
             inner join cursos c on c.id = p.curso_id
             where p.id = :id and c.user_id = :user_id'
        );
        $stmt->execute(['id' => $id, 'user_id' => $userId]);
        $periodo = $stmt->fetch();

        return $periodo ?: null;
    }
}
