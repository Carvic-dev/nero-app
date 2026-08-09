<?php

declare(strict_types=1);

namespace App\Core;

final class RateLimiter
{
    public static function permitido(string $chave, int $maxTentativas, int $janelaSegundos): bool
    {
        $bucket = intdiv(time(), $janelaSegundos);
        $pdo = Database::connection();

        $stmt = $pdo->prepare(
            'insert into rate_limits (chave, bucket, tentativas)
             values (:chave, :bucket, 1)
             on conflict (chave, bucket)
             do update set tentativas = rate_limits.tentativas + 1
             returning tentativas'
        );
        $stmt->execute(['chave' => $chave, 'bucket' => $bucket]);
        $tentativas = (int) $stmt->fetchColumn();

        $pdo->prepare('delete from rate_limits where chave = :chave and bucket < :bucket')
            ->execute(['chave' => $chave, 'bucket' => $bucket]);

        return $tentativas <= $maxTentativas;
    }

    /**
     * Pega o IP real do cliente atrás do proxy do Render. O X-Forwarded-For
     * pode vir com um IP falso na frente (enviado pelo próprio cliente), então
     * usamos o último da lista, que é o que o proxy do Render viu de fato.
     */
    public static function ipCliente(): string
    {
        $forwarded = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? '';
        if ($forwarded !== '') {
            $partes = array_map('trim', explode(',', $forwarded));
            return (string) end($partes);
        }

        return $_SERVER['REMOTE_ADDR'] ?? 'desconhecido';
    }
}
