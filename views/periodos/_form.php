<?php
/** @var array|null $periodo */
$periodo ??= null;
?>
<form method="post" action="<?= htmlspecialchars($acao) ?>">
    <?= \App\Core\Csrf::field() ?>
    <div class="form-grupo">
        <label for="nome">Nome do período</label>
        <input type="text" id="nome" name="nome" placeholder="Ex: 1º Período de Biomedicina"
               value="<?= htmlspecialchars($periodo['nome'] ?? '') ?>" required autofocus>
    </div>
    <div class="form-grupo">
        <label for="curso">Curso</label>
        <input type="text" id="curso" name="curso" placeholder="Opcional"
               value="<?= htmlspecialchars($periodo['curso'] ?? '') ?>">
    </div>
    <div class="form-grupo">
        <label for="data_inicio">Início</label>
        <input type="date" id="data_inicio" name="data_inicio" value="<?= htmlspecialchars($periodo['data_inicio'] ?? '') ?>">
    </div>
    <div class="form-grupo">
        <label for="data_fim">Fim</label>
        <input type="date" id="data_fim" name="data_fim" value="<?= htmlspecialchars($periodo['data_fim'] ?? '') ?>">
    </div>
    <button class="btn" type="submit"><?= htmlspecialchars($textoBotao) ?></button>
</form>
