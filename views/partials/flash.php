<?php

use App\Core\Flash;

$erro = Flash::get('erro');
$sucesso = Flash::get('sucesso');
?>
<?php if ($erro): ?>
    <div class="flash flash--erro"><?= htmlspecialchars($erro) ?></div>
<?php endif; ?>
<?php if ($sucesso): ?>
    <div class="flash flash--sucesso"><?= htmlspecialchars($sucesso) ?></div>
<?php endif; ?>
