<?php
$rotaAtual = 'metas';
ob_start();
?>

<head>
    <meta charset="UTF-8">
</head>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0"><i class="bi bi-bullseye me-2 text-primary"></i>Metas Financeiras</h1>
        <p class="text-muted">Acompanhe suas metas de economia e investimento</p>
    </div>
    <a href="/metas/criar" class="btn btn-success">
        <i class="bi bi-plus-lg me-1"></i>Nova Meta
    </a>
</div>

<!-- Resumo Geral -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center">
                <p class="text-muted mb-1 small">Total de Metas</p>
                <h3 class="mb-0 fw-bold"><?= $resumo['total_metas'] ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-success bg-opacity-10">
            <div class="card-body text-center">
                <p class="text-muted mb-1 small">Concluídas</p>
                <h3 class="mb-0 fw-bold text-success"><?= $resumo['concluidas'] ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-warning bg-opacity-10">
            <div class="card-body text-center">
                <p class="text-muted mb-1 small">Em Andamento</p>
                <h3 class="mb-0 fw-bold text-warning"><?= $resumo['em_andamento'] ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-danger bg-opacity-10">
            <div class="card-body text-center">
                <p class="text-muted mb-1 small">Vencidas</p>
                <h3 class="mb-0 fw-bold text-danger"><?= $resumo['vencidas'] ?></h3>
            </div>
        </div>
    </div>
</div>

<!-- Progresso Geral -->
<?php if ($resumo['total_metas'] > 0): ?>
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-transparent border-0">
            <h5 class="mb-0">Progresso Geral</h5>
        </div>
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="mb-2">
                        <div class="d-flex justify-content-between">
                            <span class="fw-medium">Total economizado vs. metas</span>
                            <span><?= number_format($resumo['percentual_geral'], 1) ?>%</span>
                        </div>
                        <div class="progress" style="height: 12px;">
                            <div class="progress-bar bg-success" style="width: <?= min(100, $resumo['percentual_geral']) ?>%;" role="progressbar"></div>
                        </div>
                    </div>
                    <small class="text-muted">
                        <?= $simbolo_moeda ?> <?= number_format($resumo['valor_total_atual'], 2, ',', '.') ?> de
                        <?= $simbolo_moeda ?> <?= number_format($resumo['valor_total_alvo'], 2, ',', '.') ?>
                    </small>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Lista de Metas -->
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <?php if (!empty($metas)): ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0" id="tabelaMetas">
                    <thead class="table-light">
                        <tr>
                            <th>Meta</th>
                            <th>Período</th>
                            <th>Progresso</th>
                            <th>Valor Atual / Alvo</th>
                            <th>Status</th>
                            <th class="text-end">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($metas as $meta): ?>
                            <?php
                            $progresso = $meta['percentual'] ?? 0;
                            $concluida = $meta['concluida'] ?? false;
                            $vencida = strtotime($meta['data_fim']) < time() && !$concluida;
                            $cor = $meta['cor'] ?? '#198754';
                            ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; background-color: <?= $cor ?>20;">
                                            <i class="<?= $meta['icone'] ?? 'bi-bullseye' ?>" style="color: <?= $cor ?>;"></i>
                                        </div>
                                        <div>
                                            <strong><?= htmlspecialchars($meta['nome']) ?></strong>
                                            <?php if (!empty($meta['descricao'])): ?>
                                                <br><small class="text-muted"><?= htmlspecialchars($meta['descricao']) ?></small>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <small>
                                        <?= date('d/m/Y', strtotime($meta['data_inicio'])) ?> -
                                        <?= date('d/m/Y', strtotime($meta['data_fim'])) ?>
                                    </small>
                                </td>
                                <td style="min-width: 200px;">
                                    <div class="progress" style="height: 8px;">
                                        <div class="progress-bar" style="background-color: <?= $cor ?>; width: <?= min(100, $progresso) ?>%;" role="progressbar"></div>
                                    </div>
                                    <small class="text-muted"><?= number_format($progresso, 1) ?>%</small>
                                </td>
                                <td>
                                    <span class="fw-medium"><?= $simbolo_moeda ?> <?= number_format($meta['valor_atual'] ?? 0, 2, ',', '.') ?></span>
                                    <span class="text-muted"> / </span>
                                    <span><?= $simbolo_moeda ?> <?= number_format($meta['valor_alvo'] ?? 0, 2, ',', '.') ?></span>
                                </td>
                                <td>
                                    <?php if ($concluida): ?>
                                        <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Concluída</span>
                                    <?php elseif ($vencida): ?>
                                        <span class="badge bg-danger"><i class="bi bi-x-circle me-1"></i>Vencida</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning text-dark"><i class="bi bi-hourglass me-1"></i>Em Andamento</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end">
                                    <div class="btn-group btn-group-sm">
                                        <a href="/metas/editar/<?= $meta['id'] ?>" class="btn btn-outline-primary" title="Editar">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <button type="button" class="btn btn-outline-success" onclick="atualizarProgresso(<?= $meta['id'] ?>, <?= $meta['valor_alvo'] ?>, '<?= $simbolo_moeda ?>')" title="Atualizar Progresso">
                                            <i class="bi bi-graph-up"></i>
                                        </button>
                                        <button type="button" class="btn btn-outline-danger" onclick="confirmarExclusao('/metas/excluir/<?= $meta['id'] ?>', 'Tem certeza que deseja excluir esta meta?')" title="Excluir">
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
                <i class="bi bi-flag fs-1 text-muted"></i>
                <p class="text-muted mt-2">Nenhuma meta cadastrada</p>
                <a href="/metas/criar" class="btn btn-success">Criar primeira meta</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
$conteudo = ob_get_clean();
$scriptsExtra = '
<script>
$(document).ready(function() {
    $("#tabelaMetas").DataTable({
        language: {
            url: "//cdn.datatables.net/plug-ins/1.13.7/i18n/pt-BR.json"
        },
        pageLength: 10,
        order: [[1, "asc"]],
        columnDefs: [
            { orderable: false, targets: -1 }
        ]
    });
});

function atualizarProgresso(id, valorAlvo, simboloMoeda) {
    Swal.fire({
        title: "Atualizar Progresso",
        html: `
            <div class="mb-3">
                <label class="form-label">Valor atual (${simboloMoeda})</label>
                <input type="number" id="valorProgresso" class="form-control" step="0.01" min="0" max="${valorAlvo}" placeholder="0.00">
            </div>
        `,
        showCancelButton: true,
        confirmButtonText: "Atualizar",
        cancelButtonText: "Cancelar",
        preConfirm: () => {
            const valor = document.getElementById("valorProgresso").value;
            if (!valor || parseFloat(valor) < 0) {
                Swal.showValidationMessage("Digite um valor válido");
                return false;
            }
            return parseFloat(valor);
        }
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.createElement("form");
            form.method = "POST";
            form.action = "/metas/atualizar-progresso/" + id;
            
            const token = document.createElement("input");
            token.type = "hidden";
            token.name = "_token";
            token.value = "<?= $csrf_token ?>";
            form.appendChild(token);
            
            const valorInput = document.createElement("input");
            valorInput.type = "hidden";
            valorInput.name = "valor";
            valorInput.value = result.value;
            form.appendChild(valorInput);
            
            document.body.appendChild(form);
            form.submit();
        }
    });
}
</script>
';
require_once __DIR__ . '/../layouts/app.php';
?>