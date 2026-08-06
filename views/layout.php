<?php

use App\Core\Auth;

$rota = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$logado = Auth::check();

$links = [
    ['href' => '/', 'label' => 'Início', 'icone' => 'home', 'ativo' => $rota === '/'],
    ['href' => '/periodos', 'label' => 'Períodos', 'icone' => 'calendar', 'ativo' => str_starts_with($rota, '/periodos') || str_starts_with($rota, '/disciplinas')],
    ['href' => '/cursos-livres', 'label' => 'Cursos livres', 'icone' => 'book', 'ativo' => str_starts_with($rota, '/cursos-livres')],
    ['href' => '/perfil', 'label' => 'Perfil', 'icone' => 'user', 'ativo' => str_starts_with($rota, '/perfil') || $rota === '/curso'],
];
?>
<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="color-scheme" content="light">
    <title><?= isset($titulo) ? htmlspecialchars($titulo) . ' · Nero' : 'Nero' ?></title>
    <link rel="icon" type="image/svg+xml" href="/assets/favicon.svg">
    <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body>
<svg xmlns="http://www.w3.org/2000/svg" style="display:none;">
    <symbol id="icon-home" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M3 9.5 12 3l9 6.5V20a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1Z"/>
    </symbol>
    <symbol id="icon-calendar" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <rect x="3" y="4" width="18" height="18" rx="3"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
    </symbol>
    <symbol id="icon-book" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M2 4h6a3 3 0 0 1 3 3v13a2.5 2.5 0 0 0-2.5-2.5H2Z"/><path d="M22 4h-6a3 3 0 0 0-3 3v13a2.5 2.5 0 0 1 2.5-2.5H22Z"/>
    </symbol>
    <symbol id="icon-user" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M19 21v-1.5A4.5 4.5 0 0 0 14.5 15h-5A4.5 4.5 0 0 0 5 19.5V21"/><circle cx="12" cy="7.5" r="4"/>
    </symbol>
    <symbol id="icon-trending-up" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/><polyline points="16 7 22 7 22 13"/>
    </symbol>
    <symbol id="icon-check-circle" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M22 11.1V12a10 10 0 1 1-5.9-9.1"/><polyline points="22 4 12 14.01 9 11.01"/>
    </symbol>
    <symbol id="icon-alert-triangle" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M10.3 3.9 1.9 18a2 2 0 0 0 1.7 3h16.9a2 2 0 0 0 1.7-3L13.8 3.9a2 2 0 0 0-3.5 0Z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>
    </symbol>
    <symbol id="icon-x-circle" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <circle cx="12" cy="12" r="9"/><line x1="9" y1="9" x2="15" y2="15"/><line x1="15" y1="9" x2="9" y2="15"/>
    </symbol>
    <symbol id="icon-log-out" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>
    </symbol>
    <symbol id="icon-inbox" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
        <polyline points="22 12 16 12 14 15 10 15 8 12 2 12"/><path d="M5.45 5.1 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.9A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.1Z"/>
    </symbol>
    <symbol id="icon-plus" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
        <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
    </symbol>
</svg>

<div class="app">
    <?php if ($logado): ?>
        <aside class="sidebar">
            <div class="marca">
                <span class="marca__selo"><svg class="nav-icone"><use href="#icon-calendar"/></svg></span>
                <span class="marca__texto">Nero</span>
            </div>
            <nav class="sidebar__nav">
                <?php foreach ($links as $link): ?>
                    <a class="sidebar__item <?= $link['ativo'] ? 'sidebar__item--ativo' : '' ?>" href="<?= $link['href'] ?>">
                        <svg class="nav-icone"><use href="#icon-<?= $link['icone'] ?>"/></svg>
                        <?= $link['label'] ?>
                    </a>
                <?php endforeach; ?>
            </nav>
            <a class="sidebar__logout" href="/logout">
                <svg class="nav-icone"><use href="#icon-log-out"/></svg>
                Sair
            </a>
        </aside>
    <?php endif; ?>

    <div class="app__content">
        <?php if (!($paginaAuth ?? false)): ?>
            <header class="topbar">
                <div class="marca">
                    <span class="marca__selo"><svg class="nav-icone"><use href="#icon-calendar"/></svg></span>
                    <span class="marca__texto">Nero</span>
                </div>
                <?php if ($logado): ?>
                    <a class="topbar__logout" href="/logout">Sair</a>
                <?php endif; ?>
            </header>
        <?php endif; ?>

        <main class="main <?= ($paginaAuth ?? false) ? 'main--auth' : '' ?>">
            <?= $content ?>
        </main>

        <?php if ($logado): ?>
            <nav class="navbar">
                <?php foreach ($links as $link): ?>
                    <a class="navbar__item <?= $link['ativo'] ? 'navbar__item--ativo' : '' ?>" href="<?= $link['href'] ?>">
                        <svg class="nav-icone"><use href="#icon-<?= $link['icone'] ?>"/></svg>
                        <span><?= $link['label'] ?></span>
                    </a>
                <?php endforeach; ?>
            </nav>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
