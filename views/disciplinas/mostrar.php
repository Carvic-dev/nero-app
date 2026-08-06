<?php require __DIR__ . '/../partials/flash.php'; ?>

<div class="card">
    <div class="lista__item" style="border:none;padding:0;">
        <h2 style="margin:0;"><?= htmlspecialchars($disciplina['nome']) ?></h2>
        <span class="badge badge--<?= $status['classe'] ?>"><?= $status['rotulo'] ?></span>
    </div>

    <p class="texto-suave">
        Média atual: <strong><?= $status['media'] !== null ? number_format($status['media'], 2) : '—' ?></strong>
        · Nota mínima: <?= number_format($status['nota_minima'], 2) ?>
        <?php if (!empty($disciplina['carga_horaria'])): ?>
            · <?= (int) $disciplina['carga_horaria'] ?>h
        <?php endif; ?>
    </p>

    <?php if ($status['necessaria_restante'] !== null): ?>
        <p>
            Você precisa de média
            <strong><?= number_format($status['necessaria_restante'], 2) ?></strong>
            nas avaliações restantes pra passar.
        </p>
    <?php elseif ($status['situacao'] === 'em_dia' || $status['situacao'] === 'em_andamento'): ?>
        <p class="texto-suave">
            Informe quantas avaliações a disciplina terá (na edição) pra calcular quanto falta pra passar.
        </p>
    <?php endif; ?>

    <a class="btn--link" href="/disciplinas/<?= (int) $disciplina['id'] ?>/editar">Editar disciplina</a>
</div>

<div class="card">
    <h3>Avaliações</h3>

    <?php if (empty($avaliacoes)): ?>
        <div class="vazio">
            <svg><use href="#icon-inbox"/></svg>
            <p>Nenhuma avaliação lançada ainda.</p>
        </div>
    <?php else: ?>
        <ul class="lista">
            <?php foreach ($avaliacoes as $avaliacao): ?>
                <li class="lista__item">
                    <div>
                        <strong><?= htmlspecialchars($avaliacao['nome']) ?></strong>
                        <div class="texto-suave">
                            <?= $avaliacao['nota'] !== null ? 'Nota ' . number_format((float) $avaliacao['nota'], 2) : 'Ainda sem nota' ?>
                            <?php if (!empty($disciplina['usa_peso'])): ?>
                                · peso <?= number_format((float) $avaliacao['peso'], 2) ?>
                            <?php endif; ?>
                            <?php if (!empty($avaliacao['data_avaliacao'])): ?>
                                · <?= htmlspecialchars($avaliacao['data_avaliacao']) ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div style="display:flex; align-items:center; gap:12px;">
                        <?php if ($avaliacao['nota'] === null): ?>
                            <span class="badge badge--aviso">Agendada</span>
                        <?php endif; ?>
                        <a class="btn--link" href="/avaliacoes/<?= (int) $avaliacao['id'] ?>/editar">Editar</a>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</div>

<div class="card">
    <h3>Simular nota</h3>
    <p class="texto-suave">Veja como uma nota hipotética mudaria sua média, sem salvar nada.</p>
    <div class="form-grupo">
        <label for="sim_nota">Nota hipotética</label>
        <input type="number" id="sim_nota" step="0.01" min="0" max="10" placeholder="Ex: 8.5">
    </div>
    <?php if (!empty($disciplina['usa_peso'])): ?>
        <div class="form-grupo">
            <label for="sim_peso">Peso</label>
            <input type="number" id="sim_peso" step="0.01" min="0.01" value="1">
        </div>
    <?php endif; ?>
    <p>Média simulada: <strong id="sim_resultado">—</strong></p>
</div>

<script>
(function () {
    var avaliacoesLancadas = <?= json_encode(array_values(array_map(
        static fn (array $a) => ['nota' => (float) $a['nota'], 'peso' => (float) $a['peso']],
        array_filter($avaliacoes, static fn (array $a) => $a['nota'] !== null)
    ))) ?>;
    var usaPeso = <?= !empty($disciplina['usa_peso']) ? 'true' : 'false' ?>;

    function simular() {
        var notaCampo = document.getElementById('sim_nota');
        var pesoCampo = document.getElementById('sim_peso');
        var resultado = document.getElementById('sim_resultado');
        var nota = parseFloat(notaCampo.value);

        if (isNaN(nota)) {
            resultado.textContent = '—';
            return;
        }

        var peso = usaPeso && pesoCampo && pesoCampo.value !== '' ? parseFloat(pesoCampo.value) : 1;
        if (isNaN(peso) || peso <= 0) {
            peso = 1;
        }

        var somaNotaPeso = 0;
        var somaPeso = 0;

        avaliacoesLancadas.forEach(function (a) {
            var p = usaPeso ? a.peso : 1;
            somaNotaPeso += a.nota * p;
            somaPeso += p;
        });

        somaNotaPeso += nota * peso;
        somaPeso += peso;

        resultado.textContent = (somaNotaPeso / somaPeso).toFixed(2);
    }

    document.getElementById('sim_nota').addEventListener('input', simular);
    var pesoCampo = document.getElementById('sim_peso');
    if (pesoCampo) {
        pesoCampo.addEventListener('input', simular);
    }
})();
</script>

<div class="card">
    <h3>Lançar ou agendar avaliação</h3>
    <p class="texto-suave">Já tem a nota? Preencha tudo. Se é uma prova futura, deixe a nota em branco — ela aparece em "Próximas avaliações" até você voltar aqui e editar.</p>
    <form method="post" action="/disciplinas/<?= (int) $disciplina['id'] ?>/avaliacoes">
        <?= \App\Core\Csrf::field() ?>
        <div class="form-grupo">
            <label for="nome">Avaliação</label>
            <input type="text" id="nome" name="nome" placeholder="Ex: Prova 1" required autofocus>
        </div>
        <div class="form-grupo">
            <label for="nota">Nota</label>
            <input type="number" id="nota" name="nota" step="0.01" min="0" max="10">
            <small>Opcional — deixe em branco pra só agendar.</small>
        </div>
        <?php if (!empty($disciplina['usa_peso'])): ?>
            <div class="form-grupo">
                <label for="peso">Peso</label>
                <input type="number" id="peso" name="peso" step="0.01" min="0.01" value="1">
            </div>
        <?php endif; ?>
        <div class="form-grupo">
            <label for="data_avaliacao">Data</label>
            <input type="date" id="data_avaliacao" name="data_avaliacao">
        </div>
        <button class="btn" type="submit">Salvar</button>
    </form>
</div>
