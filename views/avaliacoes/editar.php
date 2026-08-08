<?php require __DIR__ . '/../partials/flash.php'; ?>

<div class="card">
    <h2>Editar avaliação</h2>
    <p class="texto-suave"><?= htmlspecialchars($disciplina['nome']) ?></p>

    <form method="post" action="/avaliacoes/<?= (int) $avaliacao['id'] ?>/editar">
        <?= \App\Core\Csrf::field() ?>
        <div class="form-grupo">
            <label for="nome">Avaliação</label>
            <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($avaliacao['nome']) ?>" required autofocus>
        </div>
        <div class="form-grupo">
            <label for="nota">Nota</label>
            <input type="number" id="nota" name="nota" step="0.01" min="0" max="10"
                   value="<?= htmlspecialchars($avaliacao['nota'] !== null ? (string) $avaliacao['nota'] : '') ?>">
            <small>Deixe em branco se a avaliação ainda não foi realizada/corrigida.</small>
        </div>

        <?php require __DIR__ . '/../partials/calculadora_nota.php'; ?>

        <?php if (!empty($disciplina['usa_peso'])): ?>
            <div class="form-grupo">
                <label for="peso">Peso</label>
                <input type="number" id="peso" name="peso" step="0.01" min="0.01"
                       value="<?= htmlspecialchars((string) $avaliacao['peso']) ?>">
            </div>
        <?php endif; ?>
        <div class="form-grupo">
            <label for="data_avaliacao">Data</label>
            <input type="date" id="data_avaliacao" name="data_avaliacao"
                   value="<?= htmlspecialchars($avaliacao['data_avaliacao'] ?? '') ?>">
            <?php if (!empty($avaliacao['data_avaliacao'])): ?>
                <small>
                    <a href="<?= htmlspecialchars(\App\Core\CalendarLink::google($avaliacao['nome'], $disciplina['nome'], $avaliacao['data_avaliacao'])) ?>"
                       target="_blank" rel="noopener" title="Adicionar ao Google Calendar" aria-label="Adicionar ao Google Calendar"
                       style="display:inline-flex; align-items:center; gap:5px;">
                        <svg class="nav-icone" style="width:15px;height:15px;"><use href="#icon-calendar"/></svg> Adicionar ao Google Calendar
                    </a>
                </small>
            <?php endif; ?>
        </div>
        <button class="btn" type="submit">Salvar alterações</button>
    </form>
</div>

<form method="post" action="/avaliacoes/<?= (int) $avaliacao['id'] ?>/excluir"
      onsubmit="return confirm('Excluir esta avaliação?');">
    <?= \App\Core\Csrf::field() ?>
    <button class="btn btn--perigo" type="submit">Excluir avaliação</button>
</form>
