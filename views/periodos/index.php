<?php require __DIR__ . '/../partials/flash.php'; ?>

<div class="card">
    <h2><?= htmlspecialchars($curso['nome_curso']) ?></h2>
    <p class="texto-suave">
        <?= (int) $curso['qtd_periodos'] ?> períodos ao todo · período atual: <?= (int) $curso['periodo_atual'] ?>º
    </p>
    <a class="btn--link" href="/curso">Editar curso</a>
    <a class="btn--link" style="margin-left:14px;" href="/historico">Ver histórico completo</a>
</div>

<div class="grid-cards">
    <?php foreach ($periodos as $periodo): ?>
        <?php $atual = (int) $periodo['numero'] === (int) $curso['periodo_atual']; ?>
        <a class="periodo-card <?= $atual ? 'periodo-card--atual' : '' ?>" href="/periodos/<?= (int) $periodo['id'] ?>">
            <div class="periodo-card__topo">
                <span class="periodo-card__numero"><?= (int) $periodo['numero'] ?>º Período</span>
                <?php if ($atual): ?>
                    <span class="badge badge--info">Atual</span>
                <?php endif; ?>
            </div>
            <span class="texto-suave">
                <?= $periodo['qtd_disciplinas'] ?> disciplina<?= $periodo['qtd_disciplinas'] === 1 ? '' : 's' ?>
            </span>
        </a>
    <?php endforeach; ?>
</div>
