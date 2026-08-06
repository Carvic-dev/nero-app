<?php require __DIR__ . '/../partials/flash.php'; ?>

<div class="card">
    <h2>Meus períodos</h2>

    <?php if (empty($periodos)): ?>
        <p class="texto-suave">Você ainda não cadastrou nenhum período.</p>
    <?php else: ?>
        <ul class="lista">
            <?php foreach ($periodos as $periodo): ?>
                <li class="lista__item">
                    <a href="/periodos/<?= (int) $periodo['id'] ?>">
                        <strong><?= htmlspecialchars($periodo['nome']) ?></strong>
                        <?php if (!empty($periodo['curso'])): ?>
                            <div class="texto-suave"><?= htmlspecialchars($periodo['curso']) ?></div>
                        <?php endif; ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</div>

<a class="btn" href="/periodos/novo">+ Novo período</a>
