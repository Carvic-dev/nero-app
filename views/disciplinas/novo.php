<?php require __DIR__ . '/../partials/flash.php'; ?>

<div class="card">
    <h2>Nova disciplina</h2>
    <p class="texto-suave"><?= htmlspecialchars($periodo['nome']) ?></p>
    <?php
    $acao = '/periodos/' . $periodo['id'] . '/disciplinas';
    $textoBotao = 'Criar disciplina';
    require __DIR__ . '/_form.php';
    ?>
</div>
