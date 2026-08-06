<?php require __DIR__ . '/../partials/flash.php'; ?>

<div class="card">
    <h2>Histórico</h2>
    <p class="texto-suave">Todas as disciplinas de <?= htmlspecialchars($curso['nome_curso']) ?>, período por período.</p>
</div>

<?php if (empty($porPeriodo)): ?>
    <div class="card">
        <div class="vazio">
            <svg><use href="#icon-inbox"/></svg>
            <p>Nenhuma disciplina cadastrada ainda.</p>
        </div>
    </div>
<?php else: ?>
    <?php foreach ($porPeriodo as $numero => $disciplinas): ?>
        <div class="card">
            <h3>
                <?= (int) $numero ?>º Período
                <?php if ($numero === (int) $curso['periodo_atual']): ?>
                    <span class="badge badge--info">Atual</span>
                <?php endif; ?>
            </h3>
            <ul class="lista">
                <?php foreach ($disciplinas as $disciplina): ?>
                    <li class="lista__item">
                        <a href="/disciplinas/<?= (int) $disciplina['id'] ?>">
                            <strong><?= htmlspecialchars($disciplina['nome']) ?></strong>
                            <div class="texto-suave">Média: <?= $disciplina['status']['media'] !== null ? number_format($disciplina['status']['media'], 2) : '—' ?></div>
                        </a>
                        <span class="badge badge--<?= $disciplina['status']['classe'] ?>"><?= $disciplina['status']['rotulo'] ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endforeach; ?>
<?php endif; ?>
