<?php
$rotaAtual = 'contas';
ob_start();
?>

<head>
    <meta charset="UTF-8">
</head>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0"><i class="bi bi-wallet me-2 text-primary"></i>Contas</h1>
        <p class="text-muted">Gerencie suas contas financeiras</p>
    </div>
    <a href="/contas/criar" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Nova Conta
    </a>
</div>

<!-- Resumo Total -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <p class="text-muted mb-1 small">Saldo Total</p>
                <h3 class="mb-0 fw-bold"><?= $simbolo_moeda ?> <?= number_format($saldo_total, 2, ',', '.') ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <p class="text-muted mb-1 small">Total de Contas</p>
                <h3 class="mb-0 fw-bold"><?= count($contas) ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <p class="text-muted mb-1 small">Tipos de Conta</p>
                <h3 class="mb-0 fw-bold"><?= count($saldos_por_tipo) ?></h3>
            </div>
        </div>
    </div>
</div>

<!-- Lista de Contas -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-transparent border-0">
        <h5 class="mb-0">Todas as Contas</h5>
    </div>
    <div class="card-body p-0">
        <?php if (!empty($contas)): ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0" id="tabelaContas">
                    <thead class="table-light">
                        <tr>
                            <th>Conta</th>
                            <th>Tipo</th>
                            <th>Saldo Inicial</th>
                            <th>Saldo Atual</th>
                            <th>Status</th>
                            <th class="text-end">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($contas as $conta): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; background-color: <?= $conta['cor'] ?>20;">
                                            <i class="<?= $conta['icone'] ?> text-primary" style="color: <?= $conta['cor'] ?> !important;"></i>
                                        </div>
                                        <span class="fw-medium"><?= htmlspecialchars($conta['nome']) ?></span>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-secondary"><?= ucfirst(str_replace('_', ' ', $conta['tipo'])) ?></span>
                                </td>
                                <td><?= $simbolo_moeda ?> <?= number_format($conta['saldo_inicial'], 2, ',', '.') ?></td>
                                <td class="fw-semibold <?= (float)$conta['saldo_atual'] >= 0 ? 'text-success' : 'text-danger' ?>">
                                    <?= $simbolo_moeda ?> <?= number_format($conta['saldo_atual'], 2, ',', '.') ?>
                                </td>
                                <td>
                                    <span class="badge <?= $conta['ativa'] ? 'bg-success' : 'bg-secondary' ?>">
                                        <?= $conta['ativa'] ? 'Ativa' : 'Inativa' ?>
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="btn-group btn-group-sm">
                                        <a href="/contas/editar/<?= $conta['id'] ?>" class="btn btn-outline-primary" title="Editar">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <button type="button" class="btn btn-outline-danger" onclick="confirmarExclusao('/contas/excluir/<?= $conta['id'] ?>', 'Tem certeza que deseja excluir a conta \" <?= htmlspecialchars($conta['nome'], ENT_QUOTES) ?>\"?')" title="Excluir">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="bi bi-wallet-x fs-1 text-muted"></i>
                <p class="text-muted mt-2">Nenhuma conta cadastrada</p>
                <a href="/contas/criar" class="btn btn-primary">Criar primeira conta</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
$conteudo = ob_get_clean();
$scriptsExtra = '
<script>
$(document).ready(function() {
    $("#tabelaContas").DataTable({
        language: {
            url: "//cdn.datatables.net/plug-ins/1.13.7/i18n/pt-BR.json"
        },
        pageLength: 10,
        order: [[0, "asc"]]
    });
});
</script>
';
require_once __DIR__ . '/../layouts/app.php';
?>