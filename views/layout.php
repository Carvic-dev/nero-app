<?php

use App\Core\Auth;

$rota = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$logado = Auth::check();

$links = [
    ['href' => '/', 'label' => 'Início', 'ativo' => $rota === '/'],
    ['href' => '/periodos', 'label' => 'Períodos', 'ativo' => str_starts_with($rota, '/periodos') || str_starts_with($rota, '/disciplinas')],
    ['href' => '/cursos-livres', 'label' => 'Cursos livres', 'ativo' => str_starts_with($rota, '/cursos-livres')],
    ['href' => '/perfil', 'label' => 'Perfil', 'ativo' => str_starts_with($rota, '/perfil') || str_starts_with($rota, '/curso')],
];
?>
<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="color-scheme" content="light">
    <title><?= isset($titulo) ? htmlspecialchars($titulo) . ' · Boletim' : 'Boletim' ?></title>
    <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body>
<div class="app">
    <?php if ($logado): ?>
        <aside class="sidebar">
            <span class="sidebar__marca">Boletim</span>
            <nav class="sidebar__nav">
                <?php foreach ($links as $link): ?>
                    <a class="sidebar__item <?= $link['ativo'] ? 'sidebar__item--ativo' : '' ?>" href="<?= $link['href'] ?>"><?= $link['label'] ?></a>
                <?php endforeach; ?>
            </nav>
            <a class="sidebar__logout" href="/logout">Sair</a>
        </aside>
    <?php endif; ?>

    <div class="app__content">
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
                <?php foreach ($links as $link): ?>
                    <a class="navbar__item <?= $link['ativo'] ? 'navbar__item--ativo' : '' ?>" href="<?= $link['href'] ?>"><?= $link['label'] ?></a>
                <?php endforeach; ?>
            </nav>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
