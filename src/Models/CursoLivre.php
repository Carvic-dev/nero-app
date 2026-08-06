<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class CursoLivre
{
    public static function allForUser(int $userId): array
    {
        $stmt = Database::connection()->prepare(
            "select cl.*, ('Período ' || p.numero) as periodo_nome
             from cursos_livres cl
             left join periodos p on p.id = cl.periodo_id
             where cl.user_id = :user_id
             order by cl.data_realizacao desc nulls last, cl.id desc"
        );
        $stmt->execute(['user_id' => $userId]);

        return $stmt->fetchAll();
    }

    public static function find(int $id, int $userId): ?array
    {
        $stmt = Database::connection()->prepare(
            'select * from cursos_livres where id = :id and user_id = :user_id'
        );
        $stmt->execute(['id' => $id, 'user_id' => $userId]);
        $curso = $stmt->fetch();

        return $curso ?: null;
    }

    public static function create(
        int $userId,
        string $nomeCurso,
        ?string $disciplinaRelacionada,
        ?int $cargaHoraria,
        ?string $dataRealizacao,
        ?int $periodoId,
        ?string $certificadoPath = null
    ): int {
        $stmt = Database::connection()->prepare(
            'insert into cursos_livres
                (user_id, nome_curso, disciplina_relacionada, carga_horaria, data_realizacao, periodo_id, certificado_path)
             values
                (:user_id, :nome_curso, :disciplina_relacionada, :carga_horaria, :data_realizacao, :periodo_id, :certificado_path)
             returning id'
        );
        $stmt->execute([
            'user_id' => $userId,
            'nome_curso' => $nomeCurso,
            'disciplina_relacionada' => $disciplinaRelacionada,
            'carga_horaria' => $cargaHoraria,
            'data_realizacao' => $dataRealizacao,
            'periodo_id' => $periodoId,
            'certificado_path' => $certificadoPath,
        ]);

        return (int) $stmt->fetchColumn();
    }

    public static function update(
        int $id,
        int $userId,
        string $nomeCurso,
        ?string $disciplinaRelacionada,
        ?int $cargaHoraria,
        ?string $dataRealizacao,
        ?int $periodoId,
        ?string $certificadoPath = null
    ): void {
        $stmt = Database::connection()->prepare(
            'update cursos_livres set
                nome_curso = :nome_curso,
                disciplina_relacionada = :disciplina_relacionada,
                carga_horaria = :carga_horaria,
                data_realizacao = :data_realizacao,
                periodo_id = :periodo_id,
                certificado_path = coalesce(:certificado_path, certificado_path)
             where id = :id and user_id = :user_id'
        );
        $stmt->execute([
            'id' => $id,
            'user_id' => $userId,
            'nome_curso' => $nomeCurso,
            'disciplina_relacionada' => $disciplinaRelacionada,
            'carga_horaria' => $cargaHoraria,
            'data_realizacao' => $dataRealizacao,
            'periodo_id' => $periodoId,
            'certificado_path' => $certificadoPath,
        ]);
    }

    public static function delete(int $id, int $userId): void
    {
        $stmt = Database::connection()->prepare(
            'delete from cursos_livres where id = :id and user_id = :user_id'
        );
        $stmt->execute(['id' => $id, 'user_id' => $userId]);
    }
}
