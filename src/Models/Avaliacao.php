<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class Avaliacao
{
    public static function allForDisciplina(int $disciplinaId): array
    {
        $stmt = Database::connection()->prepare(
            'select * from avaliacoes where disciplina_id = :disciplina_id
             order by data_avaliacao nulls last, id'
        );
        $stmt->execute(['disciplina_id' => $disciplinaId]);

        return $stmt->fetchAll();
    }

    public static function create(
        int $disciplinaId,
        string $nome,
        ?float $nota,
        float $peso,
        ?string $dataAvaliacao
    ): int {
        $stmt = Database::connection()->prepare(
            'insert into avaliacoes (disciplina_id, nome, nota, peso, data_avaliacao)
             values (:disciplina_id, :nome, :nota, :peso, :data_avaliacao) returning id'
        );
        $stmt->execute([
            'disciplina_id' => $disciplinaId,
            'nome' => $nome,
            'nota' => $nota,
            'peso' => $peso,
            'data_avaliacao' => $dataAvaliacao,
        ]);

        return (int) $stmt->fetchColumn();
    }

    public static function update(
        int $id,
        string $nome,
        ?float $nota,
        float $peso,
        ?string $dataAvaliacao
    ): void {
        $stmt = Database::connection()->prepare(
            'update avaliacoes set nome = :nome, nota = :nota, peso = :peso, data_avaliacao = :data_avaliacao
             where id = :id'
        );
        $stmt->execute([
            'id' => $id,
            'nome' => $nome,
            'nota' => $nota,
            'peso' => $peso,
            'data_avaliacao' => $dataAvaliacao,
        ]);
    }

    /**
     * Busca a avaliação garantindo que ela pertence a uma disciplina
     * de um período do usuário informado.
     */
    public static function findForUser(int $id, int $userId): ?array
    {
        $stmt = Database::connection()->prepare(
            'select a.* from avaliacoes a
             inner join disciplinas d on d.id = a.disciplina_id
             inner join periodos p on p.id = d.periodo_id
             inner join cursos c on c.id = p.curso_id
             where a.id = :id and c.user_id = :user_id'
        );
        $stmt->execute(['id' => $id, 'user_id' => $userId]);
        $avaliacao = $stmt->fetch();

        return $avaliacao ?: null;
    }

    /**
     * Avaliações ainda sem nota (agendadas, não realizadas/corrigidas),
     * do curso inteiro — usado no card "Próximas avaliações" do dashboard.
     */
    public static function proximasForCurso(int $cursoId, int $limite = 5): array
    {
        $stmt = Database::connection()->prepare(
            'select a.*, d.nome as disciplina_nome, d.id as disciplina_id
             from avaliacoes a
             inner join disciplinas d on d.id = a.disciplina_id
             inner join periodos p on p.id = d.periodo_id
             where p.curso_id = :curso_id and a.nota is null
             order by a.data_avaliacao nulls last, a.id
             limit :limite'
        );
        $stmt->bindValue('curso_id', $cursoId, \PDO::PARAM_INT);
        $stmt->bindValue('limite', $limite, \PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Avaliações com data marcada dentro de um mês, do curso inteiro —
     * usado no mini-calendário do dashboard.
     */
    public static function doMesForCurso(int $cursoId, string $anoMes): array
    {
        $stmt = Database::connection()->prepare(
            'select a.*, d.nome as disciplina_nome
             from avaliacoes a
             inner join disciplinas d on d.id = a.disciplina_id
             inner join periodos p on p.id = d.periodo_id
             where p.curso_id = :curso_id
               and a.data_avaliacao is not null
               and to_char(a.data_avaliacao, \'YYYY-MM\') = :ano_mes
             order by a.data_avaliacao'
        );
        $stmt->execute(['curso_id' => $cursoId, 'ano_mes' => $anoMes]);

        return $stmt->fetchAll();
    }

    public static function delete(int $id): void
    {
        $stmt = Database::connection()->prepare('delete from avaliacoes where id = :id');
        $stmt->execute(['id' => $id]);
    }
}
