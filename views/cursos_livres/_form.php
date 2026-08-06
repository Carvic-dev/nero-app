<?php
/** @var array|null $curso */
$curso ??= null;
?>
<form method="post" action="<?= htmlspecialchars($acao) ?>">
    <?= \App\Core\Csrf::field() ?>
    <div class="form-grupo">
        <label for="nome_curso">Nome do curso</label>
        <input type="text" id="nome_curso" name="nome_curso" value="<?= htmlspecialchars($curso['nome_curso'] ?? '') ?>" required autofocus>
    </div>
    <div class="form-grupo">
        <label for="disciplina_relacionada">Disciplina relacionada</label>
        <input type="text" id="disciplina_relacionada" name="disciplina_relacionada" placeholder="Opcional"
               value="<?= htmlspecialchars($curso['disciplina_relacionada'] ?? '') ?>">
    </div>
    <div class="form-grupo">
        <label for="carga_horaria">Carga horária (h)</label>
        <input type="number" id="carga_horaria" name="carga_horaria" min="0"
               value="<?= htmlspecialchars((string) ($curso['carga_horaria'] ?? '')) ?>">
    </div>
    <div class="form-grupo">
        <label for="data_realizacao">Quando foi feito</label>
        <input type="date" id="data_realizacao" name="data_realizacao"
               value="<?= htmlspecialchars($curso['data_realizacao'] ?? '') ?>">
    </div>
    <div class="form-grupo">
        <label for="periodo_id">Período relacionado</label>
        <select id="periodo_id" name="periodo_id">
            <option value="">Nenhum</option>
            <?php foreach ($periodos as $periodo): ?>
                <option value="<?= (int) $periodo['id'] ?>" <?= (int) ($curso['periodo_id'] ?? 0) === (int) $periodo['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($periodo['nome']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <small>Opcional — em qual período do seu curso principal isso se encaixa.</small>
    </div>
    <button class="btn" type="submit"><?= htmlspecialchars($textoBotao) ?></button>
</form>
