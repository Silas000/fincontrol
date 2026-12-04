<?php
$rotaAtual = 'metas';
ob_start();
?>

<head>
    <meta charset="UTF-8">
</head>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0"><i class="bi bi-plus-circle me-2 text-success"></i>Nova Meta</h1>
        <p class="text-muted">Defina uma meta financeira para acompanhar</p>
    </div>
    <a href="/metas" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Voltar
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form method="POST" action="/metas/criar" id="formMeta">
                    <input type="hidden" name="_token" value="<?= $csrf_token ?>">

                    <div class="mb-3">
                        <label for="nome" class="form-label">Nome da Meta <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nome" name="nome" placeholder="Ex: Reserva de Emergência, Viagem, Carro Novo" required maxlength="150">
                    </div>

                    <div class="mb-3">
                        <label for="descricao" class="form-label">Descrição</label>
                        <textarea class="form-control" id="descricao" name="descricao" rows="3" placeholder="Detalhes sobre a meta..."></textarea>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="valor_alvo" class="form-label">Valor Alvo <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><?= $simbolo_moeda ?></span>
                                <input type="number" class="form-control" id="valor_alvo" name="valor_alvo" step="0.01" min="0.01" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="valor_atual" class="form-label">Valor Atual</label>
                            <div class="input-group">
                                <span class="input-group-text"><?= $simbolo_moeda ?></span>
                                <input type="number" class="form-control" id="valor_atual" name="valor_atual" step="0.01" min="0" value="0.00">
                            </div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="data_inicio" class="form-label">Data de Início <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="data_inicio" name="data_inicio" value="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="data_fim" class="form-label">Data de Fim <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="data_fim" name="data_fim" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="cor" class="form-label">Cor <span class="text-danger">*</span></label>
                            <input type="color" class="form-control form-control-color" id="cor" name="cor" value="#198754" required>
                        </div>
                        <div class="col-md-6">
                            <label for="icone" class="form-label">Ícone <span class="text-danger">*</span></label>
                            <select class="form-select" id="icone" name="icone" required>
                                <option value="bi-bullseye">Alvo</option>
                                <option value="bi-shield-check">Escudo</option>
                                <option value="bi-trophy">Troféu</option>
                                <option value="bi-gift">Presente</option>
                                <option value="bi-airplane">Viagem</option>
                                <option value="bi-car-front">Carro</option>
                                <option value="bi-house">Casa</option>
                                <option value="bi-piggy-bank">Cofrinho</option>
                                <option value="bi-graph-up">Crescimento</option>
                                <option value="bi-star">Estrela</option>
                            </select>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-check-lg me-1"></i>Criar Meta
                        </button>
                        <a href="/metas" class="btn btn-outline-secondary">Cancelar</a>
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
    const dataInicio = document.getElementById("data_inicio");
    const dataFim = document.getElementById("data_fim");
    
    dataInicio.addEventListener("change", function() {
        if (dataFim.value && dataFim.value < this.value) {
            dataFim.value = this.value;
        }
        dataFim.min = this.value;
    });

    document.getElementById("formMeta").addEventListener("submit", function(e) {
        const submitBtn = this.querySelector("button[type=submit]");
        submitBtn.disabled = true;
        submitBtn.innerHTML = "<span class=\"spinner-border spinner-border-sm me-2\"></span>Criando...";
    });
});
</script>
';
require_once __DIR__ . '/../layouts/app.php';
?>