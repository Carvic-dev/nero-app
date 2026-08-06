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

    public static function upsert(int $userId, ?string $nome, ?string $fotoPath): void
    {
        $stmt = Database::connection()->prepare(
            'insert into profiles (user_id, nome, foto_path)
             values (:user_id, :nome, :foto_path)
             on conflict (user_id) do update set
                nome = excluded.nome,
                foto_path = coalesce(excluded.foto_path, profiles.foto_path)'
        );
        $stmt->execute([
            'user_id' => $userId,
            'nome' => $nome,
            'foto_path' => $fotoPath,
        ]);
    }
}
