<?php
$rotaAtual = 'contas';
ob_start();
?>

<head>
    <meta charset="UTF-8">
</head>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0"><i class="bi bi-pencil-square me-2 text-primary"></i>Editar Conta</h1>
        <p class="text-muted">Atualize as informações da conta</p>
    </div>
    <a href="/contas" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Voltar
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form method="POST" action="/contas/editar/<?= $conta['id'] ?>" id="formConta">
                    <input type="hidden" name="_token" value="<?= $csrf_token ?>">

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="nome" class="form-label">Nome da Conta <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nome" name="nome" value="<?= htmlspecialchars($conta['nome']) ?>" required maxlength="100">
                        </div>
                        <div class="col-md-6">
                            <label for="tipo" class="form-label">Tipo <span class="text-danger">*</span></label>
                            <select class="form-select" id="tipo" name="tipo" required>
                                <?php foreach ($tipos as $valor => $label): ?>
                                    <option value="<?= $valor ?>" <?= $conta['tipo'] === $valor ? 'selected' : '' ?>><?= $label ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="saldo_atual" class="form-label">Saldo Atual <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><?= $simbolo_moeda ?></span>
                                <input type="number" class="form-control" id="saldo_atual" name="saldo_atual" step="0.01" value="<?= number_format($conta['saldo_atual'], 2, '.', '') ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="cor" class="form-label">Cor <span class="text-danger">*</span></label>
                            <input type="color" class="form-control form-control-color" id="cor" name="cor" value="<?= $conta['cor'] ?>" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="icone" class="form-label">Ícone <span class="text-danger">*</span></label>
                            <select class="form-select" id="icone" name="icone" required>
                                <?php foreach ($icones as $valor => $label): ?>
                                    <option value="<?= $valor ?>" <?= $conta['icone'] === $valor ? 'selected' : '' ?>><i class="<?= $valor ?> me-2"></i><?= $label ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check mt-4">
                                <input class="form-check-input" type="checkbox" id="ativa" name="ativa" value="1" <?= $conta['ativa'] ? 'checked' : '' ?>>
                                <label class="form-check-label" for="ativa">Conta ativa</label>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i>Atualizar
                        </button>
                        <a href="/contas" class="btn btn-outline-secondary">Cancelar</a>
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
document.getElementById("formConta").addEventListener("submit", function(e) {
    const submitBtn = this.querySelector("button[type=submit]");
    submitBtn.disabled = true;
    submitBtn.innerHTML = "<span class=\"spinner-border spinner-border-sm me-2\"></span>Atualizando...";
});
</script>
';
require_once __DIR__ . '/../layouts/app.php';
?>