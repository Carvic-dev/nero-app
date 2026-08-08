<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Flash;
use App\Core\View;
use App\Models\Avaliacao;
use App\Models\Curso;
use App\Models\Disciplina;

final class AvaliacaoController
{
    public function criar(string $disciplinaId): void
    {
        $disciplina = Disciplina::findForUser((int) $disciplinaId, (int) Auth::id());

        if ($disciplina === null) {
            http_response_code(404);
            echo 'Disciplina não encontrada.';
            return;
        }

        $this->salvarNova((int) $disciplinaId, '/disciplinas/' . $disciplinaId);
    }

    public function novaRapida(): void
    {
        $curso = Curso::findByUserId((int) Auth::id());

        if ($curso === null) {
            Flash::set('erro', 'Cadastre seu curso pra começar.');
            header('Location: /curso');
            return;
        }

        View::render('avaliacoes/nova', [
            'titulo' => 'Lançar avaliação',
            'disciplinas' => Disciplina::allForCurso((int) $curso['id']),
        ]);
    }

    public function criarRapida(): void
    {
        $disciplinaId = (int) ($_POST['disciplina_id'] ?? 0);
        $disciplina = Disciplina::findForUser($disciplinaId, (int) Auth::id());

        if ($disciplina === null) {
            Flash::set('erro', 'Selecione uma disciplina válida.');
            header('Location: /avaliacoes/nova');
            return;
        }

        $this->salvarNova($disciplinaId, '/', '/avaliacoes/nova');
    }

    private function salvarNova(int $disciplinaId, string $redirecionarSucesso, ?string $redirecionarErro = null): void
    {
        $redirecionarErro ??= $redirecionarSucesso;

        $nome = $this->resolverNome($disciplinaId);
        $nota = trim((string) ($_POST['nota'] ?? ''));
        $peso = trim((string) ($_POST['peso'] ?? ''));
        $data = trim((string) ($_POST['data_avaliacao'] ?? ''));

        if ($nome === '' || ($nota !== '' && !self::notaValida($nota))) {
            Flash::set('erro', 'Informe o nome da avaliação e, se já tiver, uma nota válida (entre 0 e 10).');
            header('Location: ' . $redirecionarErro);
            return;
        }

        $pesoValor = $peso !== '' && is_numeric($peso) ? (float) $peso : 1.0;

        if ($pesoValor <= 0) {
            Flash::set('erro', 'O peso deve ser maior que zero.');
            header('Location: ' . $redirecionarErro);
            return;
        }

        Avaliacao::create(
            $disciplinaId,
            $nome,
            $nota !== '' ? (float) $nota : null,
            $pesoValor,
            $data !== '' ? $data : null
        );

        header('Location: ' . $redirecionarSucesso);
    }

    /**
     * Monta o nome da avaliação a partir do "tipo" escolhido (Prova,
     * Trabalho...), numerando automaticamente (ex.: "Prova 2"), ou usa o
     * nome personalizado quando o tipo é "outro".
     */
    private function resolverNome(int $disciplinaId): string
    {
        $tipo = trim((string) ($_POST['tipo'] ?? ''));

        if ($tipo === 'outro') {
            return trim((string) ($_POST['nome_personalizado'] ?? ''));
        }

        if ($tipo === '') {
            return '';
        }

        $numero = Avaliacao::contarPorTipo($disciplinaId, $tipo) + 1;

        return $tipo . ' ' . $numero;
    }

    public function editar(string $id): void
    {
        $avaliacao = Avaliacao::findForUser((int) $id, (int) Auth::id());

        if ($avaliacao === null) {
            http_response_code(404);
            echo 'Avaliação não encontrada.';
            return;
        }

        $disciplina = Disciplina::findForUser((int) $avaliacao['disciplina_id'], (int) Auth::id());

        View::render('avaliacoes/editar', [
            'titulo' => 'Editar avaliação',
            'avaliacao' => $avaliacao,
            'disciplina' => $disciplina,
        ]);
    }

    public function atualizar(string $id): void
    {
        $avaliacao = Avaliacao::findForUser((int) $id, (int) Auth::id());

        if ($avaliacao === null) {
            http_response_code(404);
            echo 'Avaliação não encontrada.';
            return;
        }

        $nome = trim((string) ($_POST['nome'] ?? ''));
        $nota = trim((string) ($_POST['nota'] ?? ''));
        $peso = trim((string) ($_POST['peso'] ?? ''));
        $data = trim((string) ($_POST['data_avaliacao'] ?? ''));

        if ($nome === '' || ($nota !== '' && !self::notaValida($nota))) {
            Flash::set('erro', 'Informe o nome da avaliação e, se já tiver, uma nota válida (entre 0 e 10).');
            header('Location: /avaliacoes/' . $id . '/editar');
            return;
        }

        $pesoValor = $peso !== '' && is_numeric($peso) ? (float) $peso : 1.0;

        if ($pesoValor <= 0) {
            Flash::set('erro', 'O peso deve ser maior que zero.');
            header('Location: /avaliacoes/' . $id . '/editar');
            return;
        }

        Avaliacao::update(
            (int) $id,
            $nome,
            $nota !== '' ? (float) $nota : null,
            $pesoValor,
            $data !== '' ? $data : null
        );

        Flash::set('sucesso', 'Avaliação atualizada.');
        header('Location: /disciplinas/' . $avaliacao['disciplina_id']);
    }

    public function excluir(string $id): void
    {
        $avaliacao = Avaliacao::findForUser((int) $id, (int) Auth::id());

        if ($avaliacao === null) {
            http_response_code(404);
            echo 'Avaliação não encontrada.';
            return;
        }

        Avaliacao::delete((int) $id);
        header('Location: /disciplinas/' . $avaliacao['disciplina_id']);
    }

    private static function notaValida(string $nota): bool
    {
        return is_numeric($nota) && (float) $nota >= 0 && (float) $nota <= 10;
    }
}
