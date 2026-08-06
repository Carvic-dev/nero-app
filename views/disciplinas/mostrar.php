<?php require __DIR__ . '/../partials/flash.php'; ?>

<div class="card">
    <div class="lista__item" style="border:none;padding:0;">
        <h2 style="margin:0;"><?= htmlspecialchars($disciplina['nome']) ?></h2>
        <span class="badge badge--<?= $status['classe'] ?>"><?= $status['rotulo'] ?></span>
    </div>

    <p class="texto-suave">
        Média atual: <strong><?= $status['media'] !== null ? number_format($status['media'], 2) : '—' ?></strong>
        · Nota mínima: <?= number_format($status['nota_minima'], 2) ?>
        <?php if (!empty($disciplina['carga_horaria'])): ?>
            · <?= (int) $disciplina['carga_horaria'] ?>h
        <?php endif; ?>
    </p>

    <?php if ($status['necessaria_restante'] !== null): ?>
        <p>
            Você precisa de média
            <strong><?= number_format($status['necessaria_restante'], 2) ?></strong>
            nas avaliações restantes pra passar.
        </p>
    <?php elseif ($status['situacao'] === 'em_dia' || $status['situacao'] === 'em_andamento'): ?>
        <p class="texto-suave">
            Informe quantas avaliações a disciplina terá (na edição) pra calcular quanto falta pra passar.
        </p>
    <?php endif; ?>

    <a class="btn--link" href="/disciplinas/<?= (int) $disciplina['id'] ?>/editar">Editar disciplina</a>
</div>

<div class="card">
    <h3>Avaliações</h3>

    <?php if (empty($avaliacoes)): ?>
        <div class="vazio">
            <svg><use href="#icon-inbox"/></svg>
            <p>Nenhuma avaliação lançada ainda.</p>
        </div>
    <?php else: ?>
        <ul class="lista">
            <?php foreach ($avaliacoes as $avaliacao): ?>
                <li class="lista__item">
                    <div>
                        <strong><?= htmlspecialchars($avaliacao['nome']) ?></strong>
                        <div class="texto-suave">
                            Nota <?= number_format((float) $avaliacao['nota'], 2) ?>
                            <?php if (!empty($disciplina['usa_peso'])): ?>
                                · peso <?= number_format((float) $avaliacao['peso'], 2) ?>
                            <?php endif; ?>
                            <?php if (!empty($avaliacao['data_avaliacao'])): ?>
                                · <?= htmlspecialchars($avaliacao['data_avaliacao']) ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    <form method="post" action="/avaliacoes/<?= (int) $avaliacao['id'] ?>/excluir"
                          onsubmit="return confirm('Excluir esta avaliação?');">
                        <?= \App\Core\Csrf::field() ?>
                        <button class="btn--link" type="submit" style="color:var(--cor-perigo);">Excluir</button>
                    </form>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</div>

<div class="card">
    <h3>Lançar nota</h3>
    <form method="post" action="/disciplinas/<?= (int) $disciplina['id'] ?>/avaliacoes">
        <?= \App\Core\Csrf::field() ?>
        <div class="form-grupo">
            <label for="nome">Avaliação</label>
            <input type="text" id="nome" name="nome" placeholder="Ex: Prova 1" required autofocus>
        </div>
        <div class="form-grupo">
            <label for="nota">Nota</label>
            <input type="number" id="nota" name="nota" step="0.01" min="0" max="10" required>
        </div>
        <?php if (!empty($disciplina['usa_peso'])): ?>
            <div class="form-grupo">
                <label for="peso">Peso</label>
                <input type="number" id="peso" name="peso" step="0.01" min="0.01" value="1">
            </div>
        <?php endif; ?>
        <div class="form-grupo">
            <label for="data_avaliacao">Data</label>
            <input type="date" id="data_avaliacao" name="data_avaliacao">
        </div>
        <button class="btn" type="submit">Adicionar nota</button>
    </form>
</div>
