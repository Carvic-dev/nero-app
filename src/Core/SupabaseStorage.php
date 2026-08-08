<?php

declare(strict_types=1);

namespace App\Core;

use RuntimeException;

final class SupabaseStorage
{
    public static function upload(string $caminho, string $conteudo, string $mime): string
    {
        $url = self::baseUrl() . '/storage/v1/object/' . self::bucket() . '/' . ltrim($caminho, '/');

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => $conteudo,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . self::serviceKey(),
                'apikey: ' . self::serviceKey(),
                'Content-Type: ' . $mime,
                'x-upsert: true',
            ],
        ]);

        $resposta = curl_exec($ch);
        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $erroCurl = curl_error($ch);
        curl_close($ch);

        if ($erroCurl !== '' || $status < 200 || $status >= 300) {
            throw new RuntimeException("Falha ao enviar arquivo pro Supabase Storage (HTTP {$status}): {$erroCurl}{$resposta}");
        }

        return self::baseUrl() . '/storage/v1/object/public/' . self::bucket() . '/' . ltrim($caminho, '/');
    }

    public static function remove(string $caminhoOuUrl): void
    {
        $caminho = self::caminhoRelativo($caminhoOuUrl);

        if ($caminho !== null) {
            self::removeCaminho($caminho);
        }
    }

    public static function removeCaminho(string $caminho): void
    {
        $url = self::baseUrl() . '/storage/v1/object/' . self::bucket() . '/' . ltrim($caminho, '/');

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_CUSTOMREQUEST => 'DELETE',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . self::serviceKey(),
                'apikey: ' . self::serviceKey(),
            ],
        ]);

        curl_exec($ch);
        curl_close($ch);
    }

    /**
     * Extrai o caminho relativo dentro do bucket a partir de uma URL pública
     * já salva no banco. Retorna null se a URL não pertencer a este bucket
     * (ex.: registros antigos apontando pra /uploads/... em disco local).
     */
    private static function caminhoRelativo(string $caminhoOuUrl): ?string
    {
        $prefixo = self::baseUrl() . '/storage/v1/object/public/' . self::bucket() . '/';

        if (!str_starts_with($caminhoOuUrl, $prefixo)) {
            return null;
        }

        return substr($caminhoOuUrl, strlen($prefixo));
    }

    private static function baseUrl(): string
    {
        return rtrim(self::env('SUPABASE_URL'), '/');
    }

    private static function serviceKey(): string
    {
        return self::env('SUPABASE_SERVICE_KEY');
    }

    private static function bucket(): string
    {
        return self::env('SUPABASE_STORAGE_BUCKET', 'uploads');
    }

    private static function env(string $key, string $default = ''): string
    {
        if (isset($_ENV[$key]) && $_ENV[$key] !== '') {
            return (string) $_ENV[$key];
        }

        $valor = getenv($key);

        return $valor !== false && $valor !== '' ? $valor : $default;
    }
}
