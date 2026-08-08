<?php require __DIR__ . '/../partials/flash.php'; ?>

<div class="card">
    <h2>Lançar avaliação</h2>

    <?php if (empty($disciplinas)): ?>
        <div class="vazio">
            <svg><use href="#icon-inbox"/></svg>
            <p>Cadastre uma disciplina primeiro pra poder lançar uma avaliação.</p>
        </div>
    <?php else: ?>
        <form method="post" action="/avaliacoes/nova">
            <?= \App\Core\Csrf::field() ?>
            <div class="form-grupo">
                <label for="disciplina_id">Disciplina</label>
                <select id="disciplina_id" name="disciplina_id" required autofocus>
                    <option value="">Selecione...</option>
                    <?php foreach ($disciplinas as $disciplina): ?>
                        <option value="<?= (int) $disciplina['id'] ?>">
                            <?= htmlspecialchars($disciplina['nome']) ?> (<?= (int) $disciplina['periodo_numero'] ?>º período)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <?php require __DIR__ . '/../partials/tipo_avaliacao.php'; ?>

            <div class="form-grupo">
                <label for="nota">Nota</label>
                <input type="number" id="nota" name="nota" step="0.01" min="0" max="10">
                <small>Opcional — deixe em branco pra só agendar.</small>
            </div>

            <?php require __DIR__ . '/../partials/calculadora_nota.php'; ?>

            <div class="form-grupo">
                <label for="data_avaliacao">Data</label>
                <input type="date" id="data_avaliacao" name="data_avaliacao" value="<?= date('Y-m-d') ?>">
            </div>
            <button class="btn" type="submit">Salvar</button>
        </form>
    <?php endif; ?>
</div>
