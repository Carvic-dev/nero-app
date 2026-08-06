<?php require __DIR__ . '/../partials/flash.php'; ?>

<div class="card">
    <h2>Editar período</h2>
    <?php
    $acao = '/periodos/' . $periodo['id'] . '/editar';
    $textoBotao = 'Salvar alterações';
    require __DIR__ . '/_form.php';
    ?>
</div>

<form method="post" action="/periodos/<?= (int) $periodo['id'] ?>/excluir"
      onsubmit="return confirm('Excluir este período e todas as disciplinas dele?');">
    <?= \App\Core\Csrf::field() ?>
    <button class="btn btn--perigo" type="submit">Excluir período</button>
</form>
