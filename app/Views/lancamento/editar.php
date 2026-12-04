<?php
$rotaAtual = 'lancamentos';
require_once __DIR__ . '/../layouts/app.php';
?>

<?php ob_start(); ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0"><i class="bi bi-pencil-square me-2 text-primary"></i>Editar Lançamento</h1>
        <p class="text-muted">Atualize as informações do lançamento</p>
    </div>
    <a href="/lancamentos" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Voltar
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form method="POST" action="/lancamentos/editar/<?= $lancamento['id'] ?>" id="formLancamento">
                    <input type="hidden" name="_token" value="<?= $csrf_token ?>">

                    <div class="mb-3">
                        <label for="tipo" class="form-label">Tipo <span class="text-danger">*</span></label>
                        <div class="btn-group w-100" role="group">
                            <input type="radio" class="btn-check" name="tipo" id="tipo_receita" value="receita" <?= $lancamento['tipo'] === 'receita' ? 'checked' : '' ?> autocomplete="off">
                            <label class="btn btn-outline-success" for="tipo_receita"><i class="bi bi-arrow-down-circle me-1"></i>Receita</label>
                            
                            <input type="radio" class="btn-check" name="tipo" id="tipo_despesa" value="despesa" <?= $lancamento['tipo'] === 'despesa' ? 'checked' : '' ?> autocomplete="off">
                            <label class="btn btn-outline-danger" for="tipo_despesa"><i class="bi bi-arrow-up-circle me-1"></i>Despesa</label>
                            
                            <input type="radio" class="btn-check" name="tipo" id="tipo_transferencia" value="transferencia" <?= $lancamento['tipo'] === 'transferencia' ? 'checked' : '' ?> autocomplete="off">
                            <label class="btn btn-outline-info" for="tipo_transferencia"><i class="bi bi-arrow-left-right me-1"></i>Transferência</label>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="data_lancamento" class="form-label">Data <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="data_lancamento" name="data_lancamento" value="<?= $lancamento['data_lancamento'] ?>" required max="<?= date('Y-m-d') ?>">
                        </div>
                        <div class="col-md-6">
                            <label for="conta_id" class="form-label">Conta <span class="text-danger">*</span></label>
                            <select class="form-select" id="conta_id" name="conta_id" required>
                                <?php foreach ($contas as $conta): ?>
                                    <option value="<?= $conta['id'] ?>" <?= $lancamento['conta_id'] == $conta['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($conta['nome']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3" id="divCategoria">
                        <div class="col-md-6">
                            <label for="categoria_id" class="form-label">Categoria <span class="text-danger">*</span></label>
                            <select class="form-select" id="categoria_id" name="categoria_id" required>
                                <option value="">Selecione a categoria</option>
                                <optgroup label="Receitas">
                                    <?php foreach ($categorias_receita as $cat): ?>
                                        <option value="<?= $cat['id'] ?>" data-tipo="receita" <?= $lancamento['categoria_id'] == $cat['id'] ? 'selected' : '' ?> style="color: <?= $cat['cor'] ?>;">
                                            <i class="<?= $cat['icone'] ?> me-1"></i><?= htmlspecialchars($cat['nome']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </optgroup>
                                <optgroup label="Despesas">
                                    <?php foreach ($categorias_despesa as $cat): ?>
                                        <option value="<?= $cat['id'] ?>" data-tipo="despesa" <?= $lancamento['categoria_id'] == $cat['id'] ? 'selected' : '' ?> style="color: <?= $cat['cor'] ?>;">
                                            <i class="<?= $cat['icone'] ?> me-1"></i><?= htmlspecialchars($cat['nome']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </optgroup>
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3" id="divContaDestino" style="display: none;">
                        <div class="col-md-6">
                            <label for="conta_destino_id" class="form-label">Conta de Destino <span class="text-danger">*</span></label>
                            <select class="form-select" id="conta_destino_id" name="conta_destino_id">
                                <option value="">Selecione a conta de destino</option>
                                <?php foreach ($contas as $conta): ?>
                                    <option value="<?= $conta['id'] ?>" <?= $lancamento['conta_destino_id'] == $conta['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($conta['nome']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="descricao" class="form-label">Descrição <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="descricao" name="descricao" value="<?= htmlspecialchars($lancamento['descricao']) ?>" required maxlength="255">
                    </div>

                    <div class="mb-3">
                        <label for="valor" class="form-label">Valor <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><?= $simbolo_moeda ?></span>
                            <input type="number" class="form-control" id="valor" name="valor" step="0.01" min="0.01" value="<?= number_format($lancamento['valor'], 2, '.', '') ?>" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="observacao" class="form-label">Observação</label>
                        <textarea class="form-control" id="observacao" name="observacao" rows="3"><?= htmlspecialchars($lancamento['observacao'] ?? '') ?></textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i>Atualizar
                        </button>
                        <a href="/lancamentos" class="btn btn-outline-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
$conteudo = ob_get_clean();
$scriptsExtra = '
<script>
document.addEventListener("DOMContentLoaded", function() {
    const tipoRadios = document.querySelectorAll("input[name=tipo]");
    const divCategoria = document.getElementById("divCategoria");
    const divContaDestino = document.getElementById("divContaDestino");
    const categoriaSelect = document.getElementById("categoria_id");
    const contaDestinoSelect = document.getElementById("conta_destino_id");
    const contaOrigemSelect = document.getElementById("conta_id");

    function atualizarCampos() {
        const tipo = document.querySelector("input[name=tipo]:checked")?.value;
        
        if (tipo === "transferencia") {
            divCategoria.style.display = "none";
            categoriaSelect.required = false;
            divContaDestino.style.display = "block";
            contaDestinoSelect.required = true;
        } else {
            divCategoria.style.display = "block";
            categoriaSelect.required = true;
            divContaDestino.style.display = "none";
            contaDestinoSelect.required = false;
            
            Array.from(categoriaSelect.options).forEach(opt => {
                if (opt.value === "") return;
                const optTipo = opt.dataset.tipo;
                opt.style.display = (optTipo === tipo) ? "block" : "none";
            });
        }
        
        const contaOrigem = contaOrigemSelect.value;
        Array.from(contaDestinoSelect.options).forEach(opt => {
            if (opt.value === "") return;
            opt.style.display = (opt.value === contaOrigem) ? "none" : "block";
        });
    }

    tipoRadios.forEach(radio => {
        radio.addEventListener("change", atualizarCampos);
    });

    contaOrigemSelect.addEventListener("change", atualizarCampos);

    atualizarCampos();

    document.getElementById("formLancamento").addEventListener("submit", function(e) {
        const submitBtn = this.querySelector("button[type=submit]");
        submitBtn.disabled = true;
        submitBtn.innerHTML = "<span class=\"spinner-border spinner-border-sm me-2\"></span>Atualizando...";
    });
});
</script>
';
?>