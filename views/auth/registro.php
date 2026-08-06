<?php $paginaAuth = true; ?>

<div class="auth-caixa">
    <div class="auth-marca">
        <span class="marca__selo marca__selo--grande"><svg class="nav-icone"><use href="#icon-calendar"/></svg></span>
        <h1 class="auth-titulo">Comece agora</h1>
        <p class="texto-suave">Organize períodos, disciplinas e notas em um só lugar.</p>
    </div>

    <?php require __DIR__ . '/../partials/flash.php'; ?>

    <div class="card">
        <h2>Criar conta</h2>
        <form method="post" action="/registro">
            <?= \App\Core\Csrf::field() ?>
            <div class="form-grupo">
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" required autofocus>
            </div>
            <div class="form-grupo">
                <label for="senha">Senha</label>
                <input type="password" id="senha" name="senha" minlength="6" required>
                <small>Mínimo de 6 caracteres.</small>
            </div>
            <div class="form-grupo">
                <label for="confirmacao">Confirmar senha</label>
                <input type="password" id="confirmacao" name="confirmacao" minlength="6" required>
            </div>
            <button class="btn" type="submit">Criar conta</button>
        </form>
    </div>

    <p class="centro texto-suave">
        Já tem conta? <a href="/login">Entrar</a>
    </p>
</div>
