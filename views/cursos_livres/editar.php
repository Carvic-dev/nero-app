<?php require __DIR__ . '/../partials/flash.php'; ?>

<div class="card">
    <h2>Editar curso livre</h2>
    <?php
    $acao = '/cursos-livres/' . $curso['id'] . '/editar';
    $textoBotao = 'Salvar alterações';
    require __DIR__ . '/_form.php';
    ?>
</div>

<form method="post" action="/cursos-livres/<?= (int) $curso['id'] ?>/excluir"
      onsubmit="return confirm('Excluir este curso livre?');">
    <?= \App\Core\Csrf::field() ?>
    <button class="btn btn--perigo" type="submit">Excluir</button>
</form>
