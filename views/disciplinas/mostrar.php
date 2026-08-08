<?php require __DIR__ . '/../partials/flash.php'; ?>

<div class="card">
    <div class="lista__item" style="border:none;padding:0;">
        <h2 style="margin:0;"><?= htmlspecialchars($disciplina['nome']) ?></h2>
        <span class="badge badge--<?= $status['classe'] ?>"><?= $status['rotulo'] ?></span>
    </div>

    <div class="stat-grid stat-grid--compacto">
        <div class="stat-tile stat-tile--media">
            <div class="stat-tile__topo"><svg><use href="#icon-trending-up"/></svg></div>
            <span class="stat-tile__valor"><?= $status['media'] !== null ? number_format($status['media'], 2) : '—' ?></span>
            <span class="stat-tile__rotulo">Média atual</span>
        </div>
        <div class="stat-tile">
            <div class="stat-tile__topo"><svg><use href="#icon-check-circle"/></svg></div>
            <span class="stat-tile__valor"><?= number_format($status['nota_minima'], 2) ?></span>
            <span class="stat-tile__rotulo">Nota mínima</span>
        </div>
        <?php if (!empty($disciplina['carga_horaria'])): ?>
            <div class="stat-tile stat-tile--disciplinas">
                <div class="stat-tile__topo"><svg><use href="#icon-book"/></svg></div>
                <span class="stat-tile__valor"><?= (int) $disciplina['carga_horaria'] ?>h</span>
                <span class="stat-tile__rotulo">Carga horária</span>
            </div>
        <?php endif; ?>
        <div class="stat-tile stat-tile--pendente">
            <div class="stat-tile__topo"><svg><use href="#icon-calendar"/></svg></div>
            <span class="stat-tile__valor"><?= $status['quantidade_avaliacoes'] ?>/<?= $status['total_avaliacoes'] ?></span>
            <span class="stat-tile__rotulo">Notas lançadas</span>
        </div>
    </div>

    <?php if ($status['usou_nota_final']): ?>
        <p class="texto-suave">
            Média antes da prova final: <?= number_format($status['media_sem_final'], 2) ?> ·
            Resultado final: <strong><?= number_format($status['media'], 2) ?></strong>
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
                            <?= $avaliacao['nota'] !== null ? 'Nota ' . number_format((float) $avaliacao['nota'], 2) : 'Ainda sem nota' ?>
                            <?php if (!empty($disciplina['usa_peso'])): ?>
                                · peso <?= number_format((float) $avaliacao['peso'], 2) ?>
                            <?php endif; ?>
                            <?php if (!empty($avaliacao['data_avaliacao'])): ?>
                                · <?= htmlspecialchars($avaliacao['data_avaliacao']) ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div style="display:flex; align-items:center; gap:12px;">
                        <?php if ($avaliacao['nota'] === null): ?>
                            <span class="badge badge--aviso">Agendada</span>
                        <?php endif; ?>
                        <?php if (!empty($avaliacao['data_avaliacao'])): ?>
                            <a href="<?= htmlspecialchars(\App\Core\CalendarLink::google($avaliacao['nome'], $disciplina['nome'], $avaliacao['data_avaliacao'])) ?>"
                               target="_blank" rel="noopener" title="Adicionar ao Google Calendar" aria-label="Adicionar ao Google Calendar"
                               style="color:var(--cor-primaria); display:inline-flex;">
                                <svg class="nav-icone" style="width:19px;height:19px;"><use href="#icon-calendar"/></svg>
                            </a>
                        <?php endif; ?>
                        <a class="btn--link" href="/avaliacoes/<?= (int) $avaliacao['id'] ?>/editar">Editar</a>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</div>

<?php
$temNotas = $status['quantidade_avaliacoes'] > 0;
$concluida = in_array($status['situacao'], ['aprovado', 'reprovado'], true);
?>
<div class="card">
    <h3>Quanto falta pra passar</h3>

    <?php if (!$temNotas): ?>
        <div class="vazio">
            <svg><use href="#icon-inbox"/></svg>
            <p>Cadastre suas notas pra ter acesso à simulação.</p>
        </div>
    <?php elseif ($status['situacao'] === 'recuperacao'): ?>
        <p>
            Sua média (<?= number_format($status['media_sem_final'], 2) ?>) ficou abaixo da nota mínima, mas você tem direito a prova final.
            Precisa de <strong><?= number_format($status['nota_final_necessaria'], 2) ?></strong> na prova final pra passar.
        </p>
        <?php if ($status['nota_final_necessaria'] > 10): ?>
            <p class="texto-suave">Essa nota está acima do máximo possível (10) — dificilmente dá pra alcançar só com a prova final.</p>
        <?php endif; ?>
    <?php elseif ($concluida): ?>
        <p class="texto-suave">Todas as avaliações previstas já foram lançadas — confira a situação final no topo da página.</p>
    <?php elseif ($status['necessaria_restante'] !== null): ?>
        <p>
            Com base nas notas que você já lançou, você precisa de média
            <strong><?= number_format($status['necessaria_restante'], 2) ?></strong>
            nas avaliações restantes pra passar.
        </p>
        <?php if ($status['situacao'] === 'risco'): ?>
            <p class="texto-suave">Essa média está acima do máximo possível (10) — dificilmente dá pra alcançar só com as avaliações que faltam.</p>
        <?php endif; ?>
    <?php else: ?>
        <p class="texto-suave">Informe quantas avaliações a disciplina terá (na edição) pra calcular quanto falta pra passar.</p>
    <?php endif; ?>
</div>

<div class="card">
    <h3>Lançar ou agendar avaliação</h3>
    <p class="texto-suave">Já tem a nota? Preencha tudo. Se é uma prova futura, deixe a nota em branco — ela aparece em "Próximas avaliações" até você voltar aqui e editar.</p>
    <form method="post" action="/disciplinas/<?= (int) $disciplina['id'] ?>/avaliacoes">
        <?= \App\Core\Csrf::field() ?>
        <?php require __DIR__ . '/../partials/tipo_avaliacao.php'; ?>

        <div class="form-grupo">
            <label for="nota">Nota</label>
            <input type="number" id="nota" name="nota" step="0.01" min="0" max="10">
            <small>Opcional — deixe em branco pra só agendar.</small>
        </div>

        <?php require __DIR__ . '/../partials/calculadora_nota.php'; ?>

        <?php if (!empty($disciplina['usa_peso'])): ?>
            <div class="form-grupo">
                <label for="peso">Peso</label>
                <input type="number" id="peso" name="peso" step="0.01" min="0.01" value="1">
            </div>
        <?php endif; ?>
        <div class="form-grupo">
            <label for="data_avaliacao">Data</label>
            <input type="date" id="data_avaliacao" name="data_avaliacao" value="<?= date('Y-m-d') ?>">
        </div>
        <button class="btn" type="submit">Salvar</button>
    </form>
</div>
