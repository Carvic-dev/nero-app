<?php require __DIR__ . '/../partials/flash.php'; ?>

<div class="card">
    <h2>Cursos livres</h2>

    <?php if (empty($cursos)): ?>
        <div class="vazio">
            <svg><use href="#icon-inbox"/></svg>
            <p>Nenhum curso livre cadastrado ainda.</p>
        </div>
    <?php else: ?>
        <ul class="lista">
            <?php foreach ($cursos as $curso): ?>
                <li class="lista__item">
                    <a href="/cursos-livres/<?= (int) $curso['id'] ?>/editar">
                        <strong><?= htmlspecialchars($curso['nome_curso']) ?></strong>
                        <div class="texto-suave">
                            <?php if (!empty($curso['disciplina_relacionada'])): ?>
                                <?= htmlspecialchars($curso['disciplina_relacionada']) ?> ·
                            <?php endif; ?>
                            <?php if (!empty($curso['carga_horaria'])): ?>
                                <?= (int) $curso['carga_horaria'] ?>h ·
                            <?php endif; ?>
                            <?php if (!empty($curso['data_realizacao'])): ?>
                                <?= htmlspecialchars($curso['data_realizacao']) ?>
                            <?php endif; ?>
                            <?php if (!empty($curso['periodo_nome'])): ?>
                                <div><?= htmlspecialchars($curso['periodo_nome']) ?></div>
                            <?php endif; ?>
                        </div>
                    </a>
                    <?php if (!empty($curso['certificado_path'])): ?>
                        <a class="badge badge--info" href="<?= htmlspecialchars($curso['certificado_path']) ?>" target="_blank" rel="noopener">Certificado</a>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</div>

<a class="btn" href="/cursos-livres/novo">+ Novo curso livre</a>
