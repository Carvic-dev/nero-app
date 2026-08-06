<?php require __DIR__ . '/../partials/flash.php'; ?>

<div class="card">
    <h2>Entrar</h2>
    <form method="post" action="/login">
        <?= \App\Core\Csrf::field() ?>
        <div class="form-grupo">
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" required autofocus>
        </div>
        <div class="form-grupo">
            <label for="senha">Senha</label>
            <input type="password" id="senha" name="senha" required>
        </div>
        <button class="btn" type="submit">Entrar</button>
    </form>
</div>

<p class="centro texto-suave">
    Ainda não tem conta? <a href="/registro">Criar conta</a>
</p>
