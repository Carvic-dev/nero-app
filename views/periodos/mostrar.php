<?php

use App\Services\Boletim;

require __DIR__ . '/../partials/flash.php';
?>

<div class="card">
    <h2><?= htmlspecialchars($periodo['nome']) ?></h2>
    <?php if (!empty($periodo['curso'])): ?>
        <p class="texto-suave"><?= htmlspecialchars($periodo['curso']) ?></p>
    <?php endif; ?>
    <a class="btn--link" href="/periodos/<?= (int) $periodo['id'] ?>/editar">Editar período</a>
</div>

<div class="card">
    <h3>Disciplinas</h3>

    <?php if (empty($disciplinas)): ?>
        <p class="texto-suave">Nenhuma disciplina cadastrada neste período.</p>
    <?php else: ?>
        <ul class="lista">
            <?php foreach ($disciplinas as $disciplina): ?>
                <?php $status = Boletim::status($disciplina); ?>
                <li class="lista__item">
                    <a href="/disciplinas/<?= (int) $disciplina['id'] ?>">
                        <strong><?= htmlspecialchars($disciplina['nome']) ?></strong>
                        <div class="texto-suave">Média atual: <?= $status['media'] !== null ? number_format($status['media'], 2) : '—' ?></div>
                    </a>
                    <span class="badge badge--<?= $status['classe'] ?>"><?= $status['rotulo'] ?></span>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</div>

<a class="btn" href="/periodos/<?= (int) $periodo['id'] ?>/disciplinas/novo">+ Nova disciplina</a>
