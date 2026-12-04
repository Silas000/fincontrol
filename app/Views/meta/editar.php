<?php
$rotaAtual = 'metas';
ob_start();
?>

<head>
    <meta charset="UTF-8">
</head>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0"><i class="bi bi-pencil-square me-2 text-primary"></i>Editar Meta</h1>
        <p class="text-muted">Atualize as informações da meta</p>
    </div>
    <a href="/metas" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Voltar
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <!-- Progresso Atual -->
                <div class="card bg-light border-0 mb-4">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h5 class="mb-1"><?= htmlspecialchars($meta['nome']) ?></h5>
                                <div class="progress" style="height: 10px;">
                                    <div class="progress-bar bg-success" style="width: <?= $progresso['percentual'] ?>%;" role="progressbar"></div>
                                </div>
                                <small class="text-muted"><?= number_format($progresso['percentual'], 1) ?>% concluído</small>
                            </div>
                            <div class="col-md-4 text-md-end">
                                <div class="fw-bold text-success"><?= $simbolo_moeda ?> <?= number_format($progresso['valor_atual'], 2, ',', '.') ?></div>
                                <small class="text-muted">de <?= $simbolo_moeda ?> <?= number_format($progresso['valor_alvo'], 2, ',', '.') ?></small>
                                <?php if ($progresso['concluida']): ?>
                                    <span class="badge bg-success ms-2"><i class="bi bi-check-circle me-1"></i>Concluída</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <form method="POST" action="/metas/editar/<?= $meta['id'] ?>" id="formMeta">
                    <input type="hidden" name="_token" value="<?= $csrf_token ?>">

                    <div class="mb-3">
                        <label for="nome" class="form-label">Nome da Meta <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nome" name="nome" value="<?= htmlspecialchars($meta['nome']) ?>" required maxlength="150">
                    </div>

                    <div class="mb-3">
                        <label for="descricao" class="form-label">Descrição</label>
                        <textarea class="form-control" id="descricao" name="descricao" rows="3"><?= htmlspecialchars($meta['descricao'] ?? '') ?></textarea>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="valor_alvo" class="form-label">Valor Alvo <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><?= $simbolo_moeda ?></span>
                                <input type="number" class="form-control" id="valor_alvo" name="valor_alvo" step="0.01" min="0.01" value="<?= number_format($meta['valor_alvo'], 2, '.', '') ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="valor_atual" class="form-label">Valor Atual <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><?= $simbolo_moeda ?></span>
                                <input type="number" class="form-control" id="valor_atual" name="valor_atual" step="0.01" min="0" value="<?= number_format($meta['valor_atual'], 2, '.', '') ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="data_inicio" class="form-label">Data de Início <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="data_inicio" name="data_inicio" value="<?= $meta['data_inicio'] ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="data_fim" class="form-label">Data de Fim <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="data_fim" name="data_fim" value="<?= $meta['data_fim'] ?>" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="cor" class="form-label">Cor <span class="text-danger">*</span></label>
                            <input type="color" class="form-control form-control-color" id="cor" name="cor" value="<?= $meta['cor'] ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="icone" class="form-label">Ícone <span class="text-danger">*</span></label>
                            <select class="form-select" id="icone" name="icone" required>
                                <option value="bi-bullseye" <?= $meta['icone'] === 'bi-bullseye' ? 'selected' : '' ?>>Alvo</option>
                                <option value="bi-shield-check" <?= $meta['icone'] === 'bi-shield-check' ? 'selected' : '' ?>>Escudo</option>
                                <option value="bi-trophy" <?= $meta['icone'] === 'bi-trophy' ? 'selected' : '' ?>>Troféu</option>
                                <option value="bi-gift" <?= $meta['icone'] === 'bi-gift' ? 'selected' : '' ?>>Presente</option>
                                <option value="bi-airplane" <?= $meta['icone'] === 'bi-airplane' ? 'selected' : '' ?>>Viagem</option>
                                <option value="bi-car-front" <?= $meta['icone'] === 'bi-car-front' ? 'selected' : '' ?>>Carro</option>
                                <option value="bi-house" <?= $meta['icone'] === 'bi-house' ? 'selected' : '' ?>>Casa</option>
                                <option value="bi-piggy-bank" <?= $meta['icone'] === 'bi-piggy-bank' ? 'selected' : '' ?>>Cofrinho</option>
                                <option value="bi-graph-up" <?= $meta['icone'] === 'bi-graph-up' ? 'selected' : '' ?>>Crescimento</option>
                                <option value="bi-star" <?= $meta['icone'] === 'bi-star' ? 'selected' : '' ?>>Estrela</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="ativa" name="ativa" value="1" <?= $meta['ativa'] ? 'checked' : '' ?>>
                            <label class="form-check-label" for="ativa">Meta ativa</label>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i>Atualizar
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
        submitBtn.innerHTML = "<span class=\"spinner-border spinner-border-sm me-2\"></span>Atualizando...";
    });
});
</script>
';
require_once __DIR__ . '/../layouts/app.php';
?>