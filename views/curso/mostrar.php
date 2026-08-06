<?php require __DIR__ . '/../partials/flash.php'; ?>

<div class="card">
    <h2><?= $curso === null ? 'Cadastre seu curso' : 'Meu curso' ?></h2>
    <p class="texto-suave">
        <?= $curso === null
            ? 'Isso organiza seus períodos automaticamente e alimenta o dashboard.'
            : 'Alterar a quantidade de períodos ou o período atual atualiza sua lista de períodos.' ?>
    </p>

    <form method="post" action="/curso">
        <?= \App\Core\Csrf::field() ?>
        <div class="form-grupo">
            <label for="nome_curso">Nome do curso</label>
            <input type="text" id="nome_curso" name="nome_curso" placeholder="Ex: Engenharia de Software"
                   value="<?= htmlspecialchars($curso['nome_curso'] ?? '') ?>" required autofocus>
        </div>
        <div class="form-grupo">
            <label for="nome_instituicao">Instituição</label>
            <input type="text" id="nome_instituicao" name="nome_instituicao" placeholder="Opcional"
                   value="<?= htmlspecialchars($curso['nome_instituicao'] ?? '') ?>">
        </div>
        <div class="form-grupo">
            <label for="qtd_periodos">Quantos períodos o curso tem?</label>
            <input type="number" id="qtd_periodos" name="qtd_periodos" min="1" max="40"
                   value="<?= htmlspecialchars((string) ($curso['qtd_periodos'] ?? '')) ?>" required>
        </div>
        <div class="form-grupo">
            <label for="periodo_atual">Em qual período você está agora?</label>
            <input type="number" id="periodo_atual" name="periodo_atual" min="1" max="40"
                   value="<?= htmlspecialchars((string) ($curso['periodo_atual'] ?? 1)) ?>" required>
            <small>Os demais períodos (1º ao último) ficam disponíveis pra cadastrar disciplinas já cursadas.</small>
        </div>
        <div class="form-grupo">
            <label for="nota_minima_padrao">Nota mínima padrão para aprovação</label>
            <input type="number" id="nota_minima_padrao" name="nota_minima_padrao" step="0.01" min="0.01" max="10"
                   value="<?= htmlspecialchars((string) ($curso['nota_minima_padrao'] ?? '6.00')) ?>" required>
            <small>Usada pra pré-preencher a nota mínima ao cadastrar uma disciplina nova — dá pra ajustar em cada uma.</small>
        </div>
        <button class="btn" type="submit"><?= $curso === null ? 'Cadastrar curso' : 'Salvar alterações' ?></button>
    </form>
</div>
