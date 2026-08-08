<?php require __DIR__ . '/../partials/flash.php'; ?>

<div class="card dashboard-header">
    <?php if (!empty($profile['foto_path'])): ?>
        <img class="avatar" src="<?= htmlspecialchars($profile['foto_path']) ?>" alt="Foto de perfil">
    <?php else: ?>
        <div class="avatar"><?= htmlspecialchars(strtoupper(substr($profile['nome'] ?? $curso['nome_curso'], 0, 1))) ?></div>
    <?php endif; ?>
    <div class="dashboard-header__info">
        <h2><?= !empty($profile['nome']) ? 'Olá, ' . htmlspecialchars($profile['nome']) : 'Olá!' ?></h2>
        <p class="texto-suave">
            <?= htmlspecialchars($curso['nome_curso']) ?><?php if (!empty($curso['nome_instituicao'])): ?> · <?= htmlspecialchars($curso['nome_instituicao']) ?><?php endif; ?>
        </p>
        <div class="dashboard-header__meta">
            <span class="badge badge--info">Período <?= (int) $curso['periodo_atual'] ?> de <?= (int) $curso['qtd_periodos'] ?></span>
            <a class="btn--link" href="/curso">Editar curso</a>
        </div>
        <div class="progresso">
            <div class="progresso__trilha">
                <div class="progresso__preenchido" style="width: <?= $progressoPercentual ?>%;"></div>
            </div>
            <span class="progresso__rotulo"><?= $progressoPercentual ?>% do curso</span>
        </div>
    </div>
</div>

<div class="stat-grid">
    <div class="stat-tile stat-tile--media">
        <div class="stat-tile__topo"><svg><use href="#icon-trending-up"/></svg></div>
        <span class="stat-tile__valor"><?= $mediaGeral !== null ? number_format($mediaGeral, 1) : '—' ?></span>
        <span class="stat-tile__rotulo">Média geral</span>
    </div>
    <div class="stat-tile stat-tile--disciplinas">
        <div class="stat-tile__topo"><svg><use href="#icon-check-circle"/></svg></div>
        <span class="stat-tile__valor"><?= $disciplinasComNota ?>/<?= $totalDisciplinas ?></span>
        <span class="stat-tile__rotulo">Disciplinas com nota</span>
    </div>
    <div class="stat-tile stat-tile--risco <?= $emRisco === 0 ? 'stat-tile--zerado' : '' ?>">
        <div class="stat-tile__topo"><svg><use href="#icon-alert-triangle"/></svg></div>
        <span class="stat-tile__valor"><?= $emRisco ?></span>
        <span class="stat-tile__rotulo">Em risco</span>
    </div>
    <div class="stat-tile stat-tile--pendente <?= $pendentes === 0 ? 'stat-tile--zerado' : '' ?>">
        <div class="stat-tile__topo"><svg><use href="#icon-x-circle"/></svg></div>
        <span class="stat-tile__valor"><?= $pendentes ?></span>
        <span class="stat-tile__rotulo">Pendentes</span>
    </div>
</div>

<div class="card">
    <h3><svg class="nav-icone" style="vertical-align:-4px; margin-right:6px; color:var(--cor-primaria);"><use href="#icon-calendar"/></svg><?= htmlspecialchars($mesAtualNome) ?></h3>

    <div class="mini-calendario__semana">
        <span>D</span><span>S</span><span>T</span><span>Q</span><span>Q</span><span>S</span><span>S</span>
    </div>
    <div class="mini-calendario__grade">
        <?php for ($i = 0; $i < $primeiroDiaSemanaMesAtual; $i++): ?>
            <div class="mini-calendario__dia mini-calendario__dia--vazio"></div>
        <?php endfor; ?>
        <?php for ($dia = 1; $dia <= $diasNoMesAtual; $dia++): ?>
            <?php $temCompromisso = !empty($compromissosPorDia[$dia]); ?>
            <button type="button"
                    class="mini-calendario__dia<?= $temCompromisso ? ' mini-calendario__dia--marcado' : '' ?><?= $dia === $diaAtual ? ' mini-calendario__dia--hoje' : '' ?>"
                    <?= $temCompromisso ? 'onclick="mostrarCompromissosDoDia(' . $dia . ')"' : 'disabled' ?>><?= $dia ?></button>
        <?php endfor; ?>
    </div>

    <div id="compromissos-do-dia" class="texto-suave" style="margin-top:12px; display:none;"></div>
</div>

<script>
    const compromissosPorDia = <?= json_encode($compromissosPorDia, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;

    function mostrarCompromissosDoDia(dia) {
        const painel = document.getElementById('compromissos-do-dia');
        const compromissos = compromissosPorDia[dia] || [];
        painel.textContent = '';

        compromissos.forEach((compromisso) => {
            const linha = document.createElement('div');
            const nome = document.createElement('strong');
            nome.textContent = compromisso.nome;
            linha.appendChild(nome);
            linha.appendChild(document.createTextNode(' · ' + compromisso.disciplina));
            painel.appendChild(linha);
        });

        painel.style.display = 'block';
    }
</script>

<?php if (!empty($proximasAvaliacoes)): ?>
<div class="card">
    <h3><svg class="nav-icone" style="vertical-align:-4px; margin-right:6px; color:var(--cor-primaria);"><use href="#icon-calendar"/></svg>Próximas avaliações</h3>
    <ul class="lista">
        <?php foreach ($proximasAvaliacoes as $avaliacao): ?>
            <li class="lista__item">
                <a href="/disciplinas/<?= (int) $avaliacao['disciplina_id'] ?>">
                    <strong><?= htmlspecialchars($avaliacao['nome']) ?></strong>
                    <div class="texto-suave"><?= htmlspecialchars($avaliacao['disciplina_nome']) ?></div>
                </a>
                <?php if (!empty($avaliacao['data_avaliacao'])): ?>
                    <span class="badge badge--aviso"><?= (new DateTimeImmutable($avaliacao['data_avaliacao']))->format('d/m') ?></span>
                <?php else: ?>
                    <span class="badge badge--aviso">Sem data</span>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<div class="card">
    <h3><?= (int) $curso['periodo_atual'] ?>º Período · disciplinas atuais</h3>

    <?php if (empty($disciplinasAtuais)): ?>
        <div class="vazio">
            <svg><use href="#icon-inbox"/></svg>
            <p>Você ainda não cadastrou disciplinas do período atual.</p>
        </div>
    <?php else: ?>
        <ul class="lista">
            <?php foreach ($disciplinasAtuais as $disciplina): ?>
                <li class="lista__item">
                    <a href="/disciplinas/<?= (int) $disciplina['id'] ?>">
                        <strong><?= htmlspecialchars($disciplina['nome']) ?></strong>
                        <div class="texto-suave">Média atual: <?= $disciplina['status']['media'] !== null ? number_format($disciplina['status']['media'], 2) : '—' ?></div>
                    </a>
                    <span class="badge badge--<?= $disciplina['status']['classe'] ?>"><?= $disciplina['status']['rotulo'] ?></span>
                </li>
            <?php endforeach; ?>
        </ul>
        <p class="texto-suave">
            <?= count($disciplinasAtuais) ?> disciplina<?= count($disciplinasAtuais) === 1 ? '' : 's' ?> cadastrada<?= count($disciplinasAtuais) === 1 ? '' : 's' ?><br>
            Notas lançadas: <?= $notasLancadasPeriodoAtual ?>/<?= $avaliacoesPeriodoAtual ?> avaliações
        </p>
    <?php endif; ?>

    <?php if ($periodoAtual !== null): ?>
        <a class="btn--link" href="/periodos/<?= (int) $periodoAtual['id'] ?>/disciplinas/novo">+ Nova disciplina</a>
    <?php endif; ?>
</div>

<div style="display:flex; gap:10px;">
    <a class="btn btn--secundario" href="/periodos">Ver todos os períodos</a>
    <a class="btn btn--secundario" href="/historico">Histórico completo</a>
</div>
