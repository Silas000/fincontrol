<?php
$rotaAtual = 'categorias';
require_once __DIR__ . '/../layouts/app.php';
?>

<?php ob_start(); ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0"><i class="bi bi-pencil-square me-2 text-primary"></i>Editar Categoria</h1>
        <p class="text-muted">Atualize as informações da categoria</p>
    </div>
    <a href="/categorias" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Voltar
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form method="POST" action="/categorias/editar/<?= $categoria['id'] ?>" id="formCategoria">
                    <input type="hidden" name="_token" value="<?= $csrf_token ?>">

                    <div class="mb-3">
                        <label for="nome" class="form-label">Nome <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nome" name="nome" value="<?= htmlspecialchars($categoria['nome']) ?>" required maxlength="100">
                    </div>

                    <div class="mb-3">
                        <label for="tipo" class="form-label">Tipo <span class="text-danger">*</span></label>
                        <select class="form-select" id="tipo" name="tipo" required>
                            <option value="receita" <?= $categoria['tipo'] === 'receita' ? 'selected' : '' ?>>Receita</option>
                            <option value="despesa" <?= $categoria['tipo'] === 'despesa' ? 'selected' : '' ?>>Despesa</option>
                        </select>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="cor" class="form-label">Cor <span class="text-danger">*</span></label>
                            <input type="color" class="form-control form-control-color" id="cor" name="cor" value="<?= $categoria['cor'] ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="icone" class="form-label">Ícone <span class="text-danger">*</span></label>
                            <select class="form-select" id="icone" name="icone" required>
                                <option value="bi-tag" <?= $categoria['icone'] === 'bi-tag' ? 'selected' : '' ?>>Tag</option>
                                <option value="bi-egg-fried" <?= $categoria['icone'] === 'bi-egg-fried' ? 'selected' : '' ?>>Alimentação</option>
                                <option value="bi-bus-front" <?= $categoria['icone'] === 'bi-bus-front' ? 'selected' : '' ?>>Transporte</option>
                                <option value="bi-house" <?= $categoria['icone'] === 'bi-house' ? 'selected' : '' ?>>Moradia</option>
                                <option value="bi-heart-pulse" <?= $categoria['icone'] === 'bi-heart-pulse' ? 'selected' : '' ?>>Saúde</option>
                                <option value="bi-book" <?= $categoria['icone'] === 'bi-book' ? 'selected' : '' ?>>Educação</option>
                                <option value="bi-controller" <?= $categoria['icone'] === 'bi-controller' ? 'selected' : '' ?>>Lazer</option>
                                <option value="bi-bag" <?= $categoria['icone'] === 'bi-bag' ? 'selected' : '' ?>>Compras</option>
                                <option value="bi-cash-stack" <?= $categoria['icone'] === 'bi-cash-stack' ? 'selected' : '' ?>>Salário</option>
                                <option value="bi-laptop" <?= $categoria['icone'] === 'bi-laptop' ? 'selected' : '' ?>>Freelance</option>
                                <option value="bi-graph-up-arrow" <?= $categoria['icone'] === 'bi-graph-up-arrow' ? 'selected' : '' ?>>Investimentos</option>
                                <option value="bi-plus-circle" <?= $categoria['icone'] === 'bi-plus-circle' ? 'selected' : '' ?>>Outras</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="ativa" name="ativa" value="1" <?= $categoria['ativa'] ? 'checked' : '' ?>>
                            <label class="form-check-label" for="ativa">Categoria ativa</label>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i>Atualizar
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