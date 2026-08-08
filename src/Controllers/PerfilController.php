<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Flash;
use App\Core\SupabaseStorage;
use App\Core\View;
use App\Models\Profile;

final class PerfilController
{
    private const TIPOS_PERMITIDOS = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    private const TAMANHO_MAXIMO = 3 * 1024 * 1024; // 3 MB

    public function mostrar(): void
    {
        $profile = Profile::findByUserId((int) Auth::id());

        View::render('perfil/mostrar', [
            'titulo' => 'Perfil',
            'profile' => $profile,
        ]);
    }

    public function atualizar(): void
    {
        $userId = (int) Auth::id();
        $nome = trim((string) ($_POST['nome'] ?? '')) ?: null;

        $fotoPath = $this->tratarUpload($userId);

        if ($fotoPath === false) {
            header('Location: /perfil');
            return;
        }

        Profile::upsert($userId, $nome, $fotoPath);

        Flash::set('sucesso', 'Perfil atualizado.');
        header('Location: /perfil');
    }

    /**
     * Retorna o caminho relativo da nova foto, null se nenhum arquivo foi
     * enviado, ou false se o upload for inválido (erro já foi sinalizado).
     */
    private function tratarUpload(int $userId): string|false|null
    {
        $arquivo = $_FILES['foto'] ?? null;

        if (!$arquivo || $arquivo['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if ($arquivo['error'] !== UPLOAD_ERR_OK) {
            Flash::set('erro', 'Não foi possível enviar a foto.');
            return false;
        }

        if ($arquivo['size'] > self::TAMANHO_MAXIMO) {
            Flash::set('erro', 'A foto deve ter no máximo 3 MB.');
            return false;
        }

        $mime = mime_content_type($arquivo['tmp_name']) ?: '';
        $extensao = self::TIPOS_PERMITIDOS[$mime] ?? null;

        if ($extensao === null) {
            Flash::set('erro', 'Formato de foto inválido. Use JPG, PNG ou WEBP.');
            return false;
        }

        $conteudo = file_get_contents($arquivo['tmp_name']);

        if ($conteudo === false) {
            Flash::set('erro', 'Não foi possível enviar a foto.');
            return false;
        }

        try {
            $url = SupabaseStorage::upload("perfil-{$userId}.{$extensao}", $conteudo, $mime);
        } catch (\RuntimeException $e) {
            error_log('SupabaseStorage upload falhou: ' . $e->getMessage());
            Flash::set('erro', 'Não foi possível enviar a foto. Tente novamente. [debug: ' . $e->getMessage() . ']');
            return false;
        }

        foreach (self::TIPOS_PERMITIDOS as $ext) {
            if ($ext !== $extensao) {
                SupabaseStorage::removeCaminho("perfil-{$userId}.{$ext}");
            }
        }

        return $url;
    }
}
