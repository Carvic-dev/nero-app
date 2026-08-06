<?php require __DIR__ . '/../partials/flash.php'; ?>

<div class="card centro">
    <?php if (!empty($profile['foto_path'])): ?>
        <img class="avatar" style="margin:0 auto;" src="<?= htmlspecialchars($profile['foto_path']) ?>" alt="Foto de perfil">
    <?php else: ?>
        <div class="avatar" style="margin:0 auto;"><?= htmlspecialchars(strtoupper(substr($profile['nome'] ?? '?', 0, 1))) ?></div>
    <?php endif; ?>
</div>

<div class="card">
    <h2>Meu perfil</h2>
    <p class="texto-suave">Tudo aqui é opcional — só o login e a senha são obrigatórios.</p>

    <form method="post" action="/perfil" enctype="multipart/form-data">
        <?= \App\Core\Csrf::field() ?>
        <div class="form-grupo">
            <label for="nome">Nome</label>
            <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($profile['nome'] ?? '') ?>">
        </div>
        <div class="form-grupo">
            <label for="foto">Foto</label>
            <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/webp">
            <small>JPG, PNG ou WEBP, até 3 MB.</small>
        </div>
        <button class="btn" type="submit">Salvar</button>
    </form>
</div>

<a class="btn btn--secundario" href="/curso">Configurar curso e instituição</a>
