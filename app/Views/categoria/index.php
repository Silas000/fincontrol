<?php
$rotaAtual = 'categorias';
ob_start();
?>

<head>
    <meta charset="UTF-8">
</head>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0"><i class="bi bi-tags me-2 text-primary"></i>Categorias</h1>
        <p class="text-muted">Gerencie suas categorias financeiras</p>
    </div>
    <a href="/categorias/criar" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Nova Categoria
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent border-0">
                <h5 class="mb-0 text-success"><i class="bi bi-arrow-down-circle me-2"></i>Receitas (<?= count($receitas) ?>)</h5>
            </div>
            <div class="card-body p-0">
                <?php if (!empty($receitas)): ?>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($receitas as $cat): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 36px; height: 36px; background-color: <?= $cat['cor'] ?>20;">
                                        <i class="<?= $cat['icone'] ?>" style="color: <?= $cat['cor'] ?>;"></i>
                                    </div>
                                    <span><?= htmlspecialchars($cat['nome']) ?></span>
                                </div>
                                <div class="btn-group btn-group-sm">
                                    <a href="/categorias/editar/<?= $cat['id'] ?>" class="btn btn-outline-primary" title="Editar"><i class="bi bi-pencil"></i></a>
                                    <button type="button" class="btn btn-outline-danger" onclick="confirmarExclusao('/categorias/excluir/<?= $cat['id'] ?>', 'Excluir categoria \" <?= htmlspecialchars($cat['nome'], ENT_QUOTES) ?>\"?')" title="Excluir"><i class="bi bi-trash"></i></button>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <div class="text-center py-4 text-muted">Nenhuma categoria de receita</div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent border-0">
                <h5 class="mb-0 text-danger"><i class="bi bi-arrow-up-circle me-2"></i>Despesas (<?= count($despesas) ?>)</h5>
            </div>
            <div class="card-body p-0">
                <?php if (!empty($despesas)): ?>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($despesas as $cat): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 36px; height: 36px; background-color: <?= $cat['cor'] ?>20;">
                                        <i class="<?= $cat['icone'] ?>" style="color: <?= $cat['cor'] ?>;"></i>
                                    </div>
                                    <span><?= htmlspecialchars($cat['nome']) ?></span>
                                </div>
                                <div class="btn-group btn-group-sm">
                                    <a href="/categorias/editar/<?= $cat['id'] ?>" class="btn btn-outline-primary" title="Editar"><i class="bi bi-pencil"></i></a>
                                    <button type="button" class="btn btn-outline-danger" onclick="confirmarExclusao('/categorias/excluir/<?= $cat['id'] ?>', 'Excluir categoria \" <?= htmlspecialchars($cat['nome'], ENT_QUOTES) ?>\"?')" title="Excluir"><i class="bi bi-trash"></i></button>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <div class="text-center py-4 text-muted">Nenhuma categoria de despesa</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php
$conteudo = ob_get_clean();
require_once __DIR__ . '/../layouts/app.php';
?>