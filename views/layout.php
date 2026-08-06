<?php

use App\Core\Auth;

$rota = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$logado = Auth::check();
?>
<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title><?= isset($titulo) ? htmlspecialchars($titulo) . ' · Boletim' : 'Boletim' ?></title>
    <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body>
<div class="app">
    <header class="topbar">
        <span class="topbar__marca">Boletim</span>
        <?php if ($logado): ?>
            <a class="topbar__logout" href="/logout">Sair</a>
        <?php endif; ?>
    </header>

    <main class="main">
        <?= $content ?>
    </main>

    <?php if ($logado): ?>
        <nav class="navbar">
            <a class="navbar__item <?= str_starts_with($rota, '/periodos') || $rota === '/' ? 'navbar__item--ativo' : '' ?>" href="/periodos">Períodos</a>
            <a class="navbar__item <?= str_starts_with($rota, '/cursos-livres') ? 'navbar__item--ativo' : '' ?>" href="/cursos-livres">Cursos livres</a>
            <a class="navbar__item <?= str_starts_with($rota, '/perfil') ? 'navbar__item--ativo' : '' ?>" href="/perfil">Perfil</a>
        </nav>
    <?php endif; ?>
</div>
</body>
</html>
