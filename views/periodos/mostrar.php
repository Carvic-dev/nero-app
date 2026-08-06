<?php

use App\Services\Boletim;

require __DIR__ . '/../partials/flash.php';

$atual = (int) $periodo['numero'] === (int) $periodo['periodo_atual'];
?>

<div class="card">
    <div class="lista__item" style="border:none;padding:0;">
        <h2 style="margin:0;"><?= (int) $periodo['numero'] ?>º Período</h2>
        <?php if ($atual): ?>
            <span class="badge badge--info">Atual</span>
        <?php endif; ?>
    </div>
    <p class="texto-suave">
        <?= htmlspecialchars($periodo['nome_curso']) ?><?php if (!empty($periodo['nome_instituicao'])): ?> · <?= htmlspecialchars($periodo['nome_instituicao']) ?><?php endif; ?>
    </p>
</div>

<div class="card">
    <h3>Disciplinas</h3>

    <?php if (empty($disciplinas)): ?>
        <div class="vazio">
            <svg><use href="#icon-inbox"/></svg>
            <p>Nenhuma disciplina cadastrada neste período.</p>
        </div>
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
