<?php
/** @var array|null $disciplina */
$disciplina ??= null;
$usaPeso = !empty($disciplina['usa_peso']);
?>
<form method="post" action="<?= htmlspecialchars($acao) ?>">
    <?= \App\Core\Csrf::field() ?>
    <div class="form-grupo">
        <label for="nome">Nome da disciplina</label>
        <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($disciplina['nome'] ?? '') ?>" required autofocus>
    </div>
    <div class="form-grupo">
        <label for="carga_horaria">Carga horária (h)</label>
        <input type="number" id="carga_horaria" name="carga_horaria" min="0"
               value="<?= htmlspecialchars((string) ($disciplina['carga_horaria'] ?? '')) ?>">
    </div>
    <div class="form-grupo">
        <label for="nota_minima">Nota mínima para aprovação</label>
        <input type="number" id="nota_minima" name="nota_minima" step="0.01" min="0" max="10"
               value="<?= htmlspecialchars((string) ($disciplina['nota_minima'] ?? '6.00')) ?>">
    </div>
    <div class="form-grupo checkbox">
        <input type="checkbox" id="usa_peso" name="usa_peso" value="1" onchange="alternarPeso()" <?= $usaPeso ? 'checked' : '' ?>>
        <label for="usa_peso" style="margin:0;">Usar peso nas avaliações</label>
    </div>
    <p class="texto-suave">
        Desligado: a média é a soma das notas dividida pela quantidade de avaliações.
        Ligado: cada avaliação tem um peso próprio e a média é ponderada.
    </p>

    <div class="form-grupo" id="campo-qtd-avaliacoes">
        <label for="qtd_avaliacoes_previstas">Quantas avaliações a disciplina terá no total?</label>
        <input type="number" id="qtd_avaliacoes_previstas" name="qtd_avaliacoes_previstas" min="1"
               value="<?= htmlspecialchars((string) ($disciplina['qtd_avaliacoes_previstas'] ?? '')) ?>">
        <small>Opcional — usado pra calcular quanto falta pra passar.</small>
    </div>

    <div class="form-grupo" id="campo-peso-total">
        <label for="peso_previsto_total">Soma total dos pesos previstos</label>
        <input type="number" id="peso_previsto_total" name="peso_previsto_total" step="0.01" min="0.01"
               value="<?= htmlspecialchars((string) ($disciplina['peso_previsto_total'] ?? '')) ?>">
        <small>Opcional — ex: se as avaliações somam 10 pontos no total, informe 10.</small>
    </div>

    <div class="form-grupo">
        <label for="nota_final_piso">Piso pra prova final</label>
        <input type="number" id="nota_final_piso" name="nota_final_piso" step="0.01" min="0" max="10"
               value="<?= htmlspecialchars((string) ($disciplina['nota_final_piso'] ?? '')) ?>">
        <small>Opcional. Se a média ficar abaixo da nota mínima mas igual ou acima desse piso, a disciplina fica elegível pra prova final. Deixe em branco se não se aplica.</small>
    </div>

    <button class="btn" type="submit"><?= htmlspecialchars($textoBotao) ?></button>
</form>

<script>
    function alternarPeso() {
        const usaPeso = document.getElementById('usa_peso').checked;
        document.getElementById('campo-qtd-avaliacoes').style.display = usaPeso ? 'none' : 'block';
        document.getElementById('campo-peso-total').style.display = usaPeso ? 'block' : 'none';
    }
    alternarPeso();
</script>
