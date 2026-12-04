<?php
$rotaAtual = 'categorias';
require_once __DIR__ . '/../layouts/app.php';
?>

<?php ob_start(); ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0"><i class="bi bi-plus-circle me-2 text-primary"></i>Nova Categoria</h1>
        <p class="text-muted">Cadastre uma nova categoria financeira</p>
    </div>
    <a href="/categorias" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Voltar
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form method="POST" action="/categorias/criar" id="formCategoria">
                    <input type="hidden" name="_token" value="<?= $csrf_token ?>">

                    <div class="mb-3">
                        <label for="nome" class="form-label">Nome <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nome" name="nome" placeholder="Ex: Alimentação, Salário, Transporte" required maxlength="100">
                    </div>

                    <div class="mb-3">
                        <label for="tipo" class="form-label">Tipo <span class="text-danger">*</span></label>
                        <select class="form-select" id="tipo" name="tipo" required>
                            <option value="">Selecione o tipo</option>
                            <option value="receita">Receita</option>
                            <option value="despesa">Despesa</option>
                        </select>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="cor" class="form-label">Cor <span class="text-danger">*</span></label>
                            <input type="color" class="form-control form-control-color" id="cor" name="cor" value="#0d6efd" required>
                        </div>
                        <div class="col-md-6">
                            <label for="icone" class="form-label">Ícone <span class="text-danger">*</span></label>
                            <select class="form-select" id="icone" name="icone" required>
                                <option value="bi-tag">Tag</option>
                                <option value="bi-egg-fried">Alimentação</option>
                                <option value="bi-bus-front">Transporte</option>
                                <option value="bi-house">Moradia</option>
                                <option value="bi-heart-pulse">Saúde</option>
                                <option value="bi-book">Educação</option>
                                <option value="bi-controller">Lazer</option>
                                <option value="bi-bag">Compras</option>
                                <option value="bi-cash-stack">Salário</option>
                                <option value="bi-laptop">Freelance</option>
                                <option value="bi-graph-up-arrow">Investimentos</option>
                                <option value="bi-plus-circle">Outras</option>
                            </select>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i>Salvar
                        </button>
                        <a href="/categorias" class="btn btn-outline-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
$conteudo = ob_get_clean();
?>