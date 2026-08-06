<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class Periodo
{
    public static function allForUser(int $userId): array
    {
        $stmt = Database::connection()->prepare(
            'select * from periodos where user_id = :user_id order by data_inicio desc nulls last, id desc'
        );
        $stmt->execute(['user_id' => $userId]);

        return $stmt->fetchAll();
    }

    public static function find(int $id, int $userId): ?array
    {
        $stmt = Database::connection()->prepare(
            'select * from periodos where id = :id and user_id = :user_id'
        );
        $stmt->execute(['id' => $id, 'user_id' => $userId]);
        $periodo = $stmt->fetch();

        return $periodo ?: null;
    }

    public static function create(
        int $userId,
        string $nome,
        ?string $curso,
        ?string $dataInicio,
        ?string $dataFim
    ): int {
        $stmt = Database::connection()->prepare(
            'insert into periodos (user_id, nome, curso, data_inicio, data_fim)
             values (:user_id, :nome, :curso, :data_inicio, :data_fim) returning id'
        );
        $stmt->execute([
            'user_id' => $userId,
            'nome' => $nome,
            'curso' => $curso,
            'data_inicio' => $dataInicio,
            'data_fim' => $dataFim,
        ]);

        return (int) $stmt->fetchColumn();
    }

    public static function update(
        int $id,
        int $userId,
        string $nome,
        ?string $curso,
        ?string $dataInicio,
        ?string $dataFim
    ): void {
        $stmt = Database::connection()->prepare(
            'update periodos set nome = :nome, curso = :curso, data_inicio = :data_inicio, data_fim = :data_fim
             where id = :id and user_id = :user_id'
        );
        $stmt->execute([
            'id' => $id,
            'user_id' => $userId,
            'nome' => $nome,
            'curso' => $curso,
            'data_inicio' => $dataInicio,
            'data_fim' => $dataFim,
        ]);
    }

    public static function delete(int $id, int $userId): void
    {
        $stmt = Database::connection()->prepare(
            'delete from periodos where id = :id and user_id = :user_id'
        );
        $stmt->execute(['id' => $id, 'user_id' => $userId]);
    }
}
