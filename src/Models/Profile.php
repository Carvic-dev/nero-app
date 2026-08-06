<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class Profile
{
    public static function findByUserId(int $userId): ?array
    {
        $stmt = Database::connection()->prepare(
            'select * from profiles where user_id = :user_id'
        );
        $stmt->execute(['user_id' => $userId]);
        $profile = $stmt->fetch();

        return $profile ?: null;
    }

    public static function upsert(int $userId, ?string $nome, ?string $instituicao, ?string $fotoPath): void
    {
        $stmt = Database::connection()->prepare(
            'insert into profiles (user_id, nome, instituicao, foto_path)
             values (:user_id, :nome, :instituicao, :foto_path)
             on conflict (user_id) do update set
                nome = excluded.nome,
                instituicao = excluded.instituicao,
                foto_path = coalesce(excluded.foto_path, profiles.foto_path)'
        );
        $stmt->execute([
            'user_id' => $userId,
            'nome' => $nome,
            'instituicao' => $instituicao,
            'foto_path' => $fotoPath,
        ]);
    }
}
