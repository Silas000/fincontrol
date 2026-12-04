<?php
$rotaAtual = 'contas';
ob_start();
?>

<head>
    <meta charset="UTF-8">
</head>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0"><i class="bi bi-plus-circle me-2 text-primary"></i>Nova Conta</h1>
        <p class="text-muted">Cadastre uma nova conta financeira</p>
    </div>
    <a href="/contas" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Voltar
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form method="POST" action="/contas/criar" id="formConta">
                    <input type="hidden" name="_token" value="<?= $csrf_token ?>">

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="nome" class="form-label">Nome da Conta <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nome" name="nome" placeholder="Ex: Nubank, Carteira, Investimentos" required maxlength="100">
                        </div>
                        <div class="col-md-6">
                            <label for="tipo" class="form-label">Tipo <span class="text-danger">*</span></label>
                            <select class="form-select" id="tipo" name="tipo" required>
                                <option value="">Selecione o tipo</option>
                                <?php foreach ($tipos as $valor => $label): ?>
                                    <option value="<?= $valor ?>"><?= $label ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="saldo_inicial" class="form-label">Saldo Inicial <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><?= $simbolo_moeda ?></span>
                                <input type="number" class="form-control" id="saldo_inicial" name="saldo_inicial" step="0.01" min="0" value="0.00" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="cor" class="form-label">Cor <span class="text-danger">*</span></label>
                            <input type="color" class="form-control form-control-color" id="cor" name="cor" value="#0d6efd" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="icone" class="form-label">Ícone <span class="text-danger">*</span></label>
                            <select class="form-select" id="icone" name="icone" required>
                                <option value="">Selecione um ícone</option>
                                <?php foreach ($icones as $valor => $label): ?>
                                    <option value="<?= $valor ?>"><i class="<?= $valor ?> me-2"></i><?= $label ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i>Salvar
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
    submitBtn.innerHTML = "<span class=\"spinner-border spinner-border-sm me-2\"></span>Salvando...";
});
</script>
';
require_once __DIR__ . '/../layouts/app.php';
?>