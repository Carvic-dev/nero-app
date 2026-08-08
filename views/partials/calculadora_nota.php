<div class="form-grupo checkbox">
    <input type="checkbox" id="usa_criterios" onchange="alternarCriterios()">
    <label for="usa_criterios" style="margin:0;">Usar nota ponderada por critérios</label>
</div>
<p class="texto-suave">
    Pra cada critério, informe quanto ele vale e a nota (0-10) que você tirou nele — os pontos ganhos são (nota / 10) × valor. Pontos extras completam até 10, mas não passam disso.
    <button type="button" class="btn--link" onclick="document.getElementById('modal-ajuda-criterios').showModal()">Ficou com dúvidas? Saiba mais aqui</button>
</p>

<dialog id="modal-ajuda-criterios">
    <h3 style="margin-bottom:14px;">Como funciona a nota por critérios</h3>

    <p style="margin-bottom:16px; line-height:1.5;">
        Cada critério tem um <strong>valor</strong> (quantos pontos ele representa do total) e uma <strong>nota</strong> de 0 a 10, como se fosse avaliado sozinho.
    </p>

    <div style="background:var(--cor-primaria-pastel); color:var(--cor-primaria-escura); border-radius:var(--raio-peq); padding:14px 16px; text-align:center; font-weight:700; font-size:1.05rem; margin-bottom:16px;">
        Pontos ganhos = (nota ÷ 10) × valor
    </div>

    <div style="background:var(--cor-sucesso-pastel); border-radius:var(--raio-peq); padding:14px 16px; margin-bottom:20px;">
        <p style="margin:0 0 6px; font-size:0.78rem; font-weight:700; text-transform:uppercase; letter-spacing:0.03em; color:var(--cor-sucesso);">Exemplo</p>
        <p style="margin:0; line-height:1.5;">
            Em Psicologia, um critério vale <strong>5</strong> e você tirou <strong>10</strong> (nota máxima) — os pontos ganhos são (10 ÷ 10) × 5 = <strong style="color:var(--cor-sucesso);">5</strong>.
        </p>
    </div>

    <button class="btn" type="button" onclick="document.getElementById('modal-ajuda-criterios').close()">Entendi</button>
</dialog>

<div id="criterios-container" style="display:none;">
    <div id="criterios-linhas"></div>
    <button type="button" class="btn--link" onclick="adicionarCriterio()">+ Adicionar critério</button>

    <div class="form-grupo">
        <label for="pontos_extras">Pontos extras</label>
        <input type="number" id="pontos_extras" step="0.01" min="0" value="0" oninput="recalcularNota()">
    </div>

    <p class="texto-suave">Nota calculada: <strong id="nota-calculada">0.00</strong></p>
    <p class="texto-suave" id="mini-historico" style="display:none;"></p>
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
            '<input type="text" placeholder="Critério" style="flex:2; min-width:0;" oninput="recalcularNota()">' +
            '<input type="number" placeholder="Vale" step="0.01" min="0" style="flex:1; min-width:0;" oninput="recalcularNota()">' +
            '<input type="number" placeholder="Nota (0-10)" step="0.01" min="0" max="10" style="flex:1; min-width:0;" oninput="recalcularNota()">' +
            '<span class="texto-suave" style="flex:0 0 auto; min-width:56px; text-align:right;">= 0.00</span>' +
            '<button type="button" class="btn--link" onclick="this.parentElement.remove(); recalcularNota();">remover</button>';

        document.getElementById('criterios-linhas').appendChild(linha);
    }

    function recalcularNota() {
        let soma = 0;
        const resumo = [];

        document.querySelectorAll('#criterios-linhas .criterio-linha').forEach((linha) => {
            const nomeCriterio = linha.children[0].value.trim();
            const vale = parseFloat(linha.children[1].value) || 0;
            const nota = parseFloat(linha.children[2].value) || 0;
            const pontosGanhos = (nota / 10) * vale;

            linha.children[3].textContent = '= ' + pontosGanhos.toFixed(2);
            soma += pontosGanhos;

            if (nomeCriterio !== '') {
                resumo.push(nomeCriterio + ' ' + pontosGanhos.toFixed(2));
            }
        });

        const extras = parseFloat(document.getElementById('pontos_extras').value) || 0;

        if (extras > 0) {
            resumo.push('Ponto extra ' + extras.toFixed(2));
        }

        const total = Math.min(soma + extras, 10);

        document.getElementById('nota-calculada').textContent = total.toFixed(2);
        document.getElementById('nota').value = total.toFixed(2);

        const miniHistorico = document.getElementById('mini-historico');
        miniHistorico.textContent = resumo.join(' · ');
        miniHistorico.style.display = resumo.length > 0 ? 'block' : 'none';
    }
</script>
