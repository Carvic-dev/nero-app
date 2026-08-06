<?php require __DIR__ . '/../partials/flash.php'; ?>

<div class="card centro">
    <?php if (!empty($profile['foto_path'])): ?>
        <img src="<?= htmlspecialchars($profile['foto_path']) ?>" alt="Foto de perfil"
             style="width:96px;height:96px;border-radius:50%;object-fit:cover;">
    <?php else: ?>
        <div style="width:96px;height:96px;border-radius:50%;background:var(--cor-bg);
                    display:flex;align-items:center;justify-content:center;margin:0 auto;
                    color:var(--cor-texto-suave);font-size:1.6rem;">
            <?= htmlspecialchars(strtoupper(substr($profile['nome'] ?? '?', 0, 1))) ?>
        </div>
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
            <label for="instituicao">Instituição</label>
            <input type="text" id="instituicao" name="instituicao" value="<?= htmlspecialchars($profile['instituicao'] ?? '') ?>">
        </div>
        <div class="form-grupo">
            <label for="foto">Foto</label>
            <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/webp">
            <small>JPG, PNG ou WEBP, até 3 MB.</small>
        </div>
        <button class="btn" type="submit">Salvar</button>
    </form>
</div>
