<div class="form-grupo checkbox">
    <input type="checkbox" id="usa_criterios" onchange="alternarCriterios()">
    <label for="usa_criterios" style="margin:0;">Usar nota ponderada por critérios</label>
</div>
<p class="texto-suave">
    Some quanto cada critério (questão, item do trabalho etc.) vale e quanto você tirou. Pontos extras completam até 10, mas não passam disso.
</p>

<div id="criterios-container" style="display:none;">
    <div id="criterios-linhas"></div>
    <button type="button" class="btn--link" onclick="adicionarCriterio()">+ Adicionar critério</button>

    <div class="form-grupo">
        <label for="pontos_extras">Pontos extras</label>
        <input type="number" id="pontos_extras" step="0.01" min="0" value="0" oninput="recalcularNota()">
    </div>

    <p class="texto-suave">Nota calculada: <strong id="nota-calculada">0.00</strong></p>
</div>

<script>
    function alternarCriterios() {
        const ativo = document.getElementById('usa_criterios').checked;
        document.getElementById('criterios-container').style.display = ativo ? 'block' : 'none';
        document.getElementById('nota').readOnly = ativo;

        if (ativo) {
            if (document.getElementById('criterios-linhas').children.length === 0) {
                adicionarCriterio();
            }
            recalcularNota();
        }
    }

    function adicionarCriterio() {
        const linha = document.createElement('div');
        linha.className = 'criterio-linha';
        linha.style.cssText = 'display:flex; gap:8px; align-items:center; margin-bottom:10px;';
        linha.innerHTML =
            '<input type="text" placeholder="Critério" style="flex:2; min-width:0;">' +
            '<input type="number" placeholder="Vale" step="0.01" min="0" style="flex:1; min-width:0;" oninput="recalcularNota()">' +
            '<input type="number" placeholder="Tirei" step="0.01" min="0" style="flex:1; min-width:0;" oninput="recalcularNota()">' +
            '<button type="button" class="btn--link" onclick="this.parentElement.remove(); recalcularNota();">remover</button>';

        document.getElementById('criterios-linhas').appendChild(linha);
    }

    function recalcularNota() {
        let soma = 0;

        document.querySelectorAll('#criterios-linhas .criterio-linha').forEach((linha) => {
            const tirei = parseFloat(linha.children[2].value) || 0;
            soma += tirei;
        });

        const extras = parseFloat(document.getElementById('pontos_extras').value) || 0;
        const total = Math.min(soma + extras, 10);

        document.getElementById('nota-calculada').textContent = total.toFixed(2);
        document.getElementById('nota').value = total.toFixed(2);
    }
</script>
