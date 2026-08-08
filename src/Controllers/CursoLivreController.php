<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Flash;
use App\Core\SupabaseStorage;
use App\Core\View;
use App\Models\Curso;
use App\Models\CursoLivre;
use App\Models\Periodo;

final class CursoLivreController
{
    private const TAMANHO_MAXIMO = 5 * 1024 * 1024; // 5 MB

    public function index(): void
    {
        View::render('cursos_livres/index', [
            'titulo' => 'Cursos livres',
            'cursos' => CursoLivre::allForUser((int) Auth::id()),
        ]);
    }

    public function novo(): void
    {
        View::render('cursos_livres/novo', [
            'titulo' => 'Novo curso livre',
            'periodos' => $this->periodosDoUsuario(),
        ]);
    }

    public function criar(): void
    {
        $nomeCurso = trim((string) ($_POST['nome_curso'] ?? ''));

        if ($nomeCurso === '') {
            Flash::set('erro', 'Informe o nome do curso.');
            header('Location: /cursos-livres/novo');
            return;
        }

        $certificadoPath = $this->tratarCertificado();

        if ($certificadoPath === false) {
            header('Location: /cursos-livres/novo');
            return;
        }

        CursoLivre::create(
            (int) Auth::id(),
            $nomeCurso,
            $this->campoOpcional('disciplina_relacionada'),
            $this->intOpcional('carga_horaria'),
            $this->campoOpcional('data_realizacao'),
            $this->intOpcional('periodo_id'),
            $certificadoPath
        );

        header('Location: /cursos-livres');
    }

    public function editar(string $id): void
    {
        $curso = CursoLivre::find((int) $id, (int) Auth::id());

        if ($curso === null) {
            http_response_code(404);
            echo 'Curso livre não encontrado.';
            return;
        }

        View::render('cursos_livres/editar', [
            'titulo' => 'Editar curso livre',
            'curso' => $curso,
            'periodos' => $this->periodosDoUsuario(),
        ]);
    }

    public function atualizar(string $id): void
    {
        $curso = CursoLivre::find((int) $id, (int) Auth::id());

        if ($curso === null) {
            http_response_code(404);
            echo 'Curso livre não encontrado.';
            return;
        }

        $nomeCurso = trim((string) ($_POST['nome_curso'] ?? ''));

        if ($nomeCurso === '') {
            Flash::set('erro', 'Informe o nome do curso.');
            header('Location: /cursos-livres/' . $id . '/editar');
            return;
        }

        $certificadoPath = $this->tratarCertificado($curso['certificado_path'] ?? null);

        if ($certificadoPath === false) {
            header('Location: /cursos-livres/' . $id . '/editar');
            return;
        }

        CursoLivre::update(
            (int) $id,
            (int) Auth::id(),
            $nomeCurso,
            $this->campoOpcional('disciplina_relacionada'),
            $this->intOpcional('carga_horaria'),
            $this->campoOpcional('data_realizacao'),
            $this->intOpcional('periodo_id'),
            $certificadoPath
        );

        header('Location: /cursos-livres');
    }

    public function excluir(string $id): void
    {
        CursoLivre::delete((int) $id, (int) Auth::id());
        header('Location: /cursos-livres');
    }

    private function campoOpcional(string $nome): ?string
    {
        $valor = trim((string) ($_POST[$nome] ?? ''));

        return $valor !== '' ? $valor : null;
    }

    private function intOpcional(string $campo): ?int
    {
        $valor = trim((string) ($_POST[$campo] ?? ''));

        return $valor !== '' ? (int) $valor : null;
    }

    private function periodosDoUsuario(): array
    {
        $curso = Curso::findByUserId((int) Auth::id());

        return $curso !== null ? Periodo::allForCurso((int) $curso['id']) : [];
    }

    /**
     * Retorna o caminho relativo do novo certificado, null se nenhum arquivo
     * foi enviado, ou false se o upload for inválido (erro já sinalizado).
     */
    private function tratarCertificado(?string $caminhoAnterior = null): string|false|null
    {
        $arquivo = $_FILES['certificado'] ?? null;

        if (!$arquivo || $arquivo['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if ($arquivo['error'] !== UPLOAD_ERR_OK) {
            Flash::set('erro', 'Não foi possível enviar o certificado.');
            return false;
        }

        if ($arquivo['size'] > self::TAMANHO_MAXIMO) {
            Flash::set('erro', 'O certificado deve ter no máximo 5 MB.');
            return false;
        }

        if ((mime_content_type($arquivo['tmp_name']) ?: '') !== 'application/pdf') {
            Flash::set('erro', 'O certificado precisa ser um arquivo PDF.');
            return false;
        }

        $conteudo = file_get_contents($arquivo['tmp_name']);

        if ($conteudo === false) {
            Flash::set('erro', 'Não foi possível enviar o certificado.');
            return false;
        }

        $nomeArquivo = 'certificado-' . bin2hex(random_bytes(8)) . '.pdf';

        try {
            $url = SupabaseStorage::upload($nomeArquivo, $conteudo, 'application/pdf');
        } catch (\RuntimeException) {
            Flash::set('erro', 'Não foi possível enviar o certificado. Tente novamente.');
            return false;
        }

        if ($caminhoAnterior !== null) {
            SupabaseStorage::remove($caminhoAnterior);
        }

        return $url;
    }
}
