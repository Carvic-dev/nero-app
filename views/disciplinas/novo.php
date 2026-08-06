<?php require __DIR__ . '/../partials/flash.php'; ?>

<div class="card">
    <h2>Nova disciplina</h2>
    <p class="texto-suave">
        <?= (int) $periodo['numero'] ?>º Período
        <?php if ((int) $periodo['numero'] === (int) $periodo['periodo_atual']): ?>
            <span class="badge badge--info">Atual</span>
        <?php endif; ?>
    </p>
    <?php
    $acao = '/periodos/' . $periodo['id'] . '/disciplinas';
    $textoBotao = 'Criar disciplina';
    $disciplina = ['nota_minima' => $periodo['nota_minima_padrao']];
    require __DIR__ . '/_form.php';
    ?>
</div>
