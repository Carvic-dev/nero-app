<div class="form-grupo">
    <label for="tipo">Tipo</label>
    <select id="tipo" name="tipo" onchange="alternarNomePersonalizado()" required>
        <option value="Prova">Prova</option>
        <option value="Trabalho">Trabalho</option>
        <option value="Atividade">Atividade</option>
        <option value="Seminário">Seminário</option>
        <option value="Reposição">Reposição (substitui a menor nota)</option>
        <option value="Nota Final">Nota Final</option>
        <option value="outro">Outro</option>
    </select>
    <small>O nome é numerado sozinho (ex.: "Prova 2" se já existir uma "Prova 1").</small>
</div>
<div class="form-grupo" id="campo-nome-personalizado" style="display:none;">
    <label for="nome_personalizado">Nome personalizado</label>
    <input type="text" id="nome_personalizado" name="nome_personalizado" placeholder="Ex: Prova substitutiva">
</div>

<script>
    function alternarNomePersonalizado() {
        const personalizado = document.getElementById('tipo').value === 'outro';
        document.getElementById('campo-nome-personalizado').style.display = personalizado ? 'block' : 'none';
        document.getElementById('nome_personalizado').required = personalizado;
    }
    alternarNomePersonalizado();
</script>
