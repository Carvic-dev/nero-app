<?php require __DIR__ . '/../partials/flash.php'; ?>

<div class="card">
    <h2>Editar disciplina</h2>
    <?php
    $acao = '/disciplinas/' . $disciplina['id'] . '/editar';
    $textoBotao = 'Salvar alterações';
    require __DIR__ . '/_form.php';
    ?>
</div>

<form method="post" action="/disciplinas/<?= (int) $disciplina['id'] ?>/excluir"
      onsubmit="return confirm('Excluir esta disciplina e todas as avaliações dela?');">
    <?= \App\Core\Csrf::field() ?>
    <button class="btn btn--perigo" type="submit">Excluir disciplina</button>
</form>
