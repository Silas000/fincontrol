<?php
$rotaAtual = 'lancamentos';
ob_start();
?>
<meta charset="UTF-8">
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0"><i class="bi bi-journal-plus me-2 text-primary"></i>Lançamentos</h1>
        <p class="text-muted">Gerencie suas receitas, despesas e transferências</p>
    </div>
    <div class="btn-group">
        <a href="/lancamentos/criar?tipo=receita" class="btn btn-success">
            <i class="bi bi-plus-lg me-1"></i>Receita
        </a>
        <a href="/lancamentos/criar?tipo=despesa" class="btn btn-danger">
            <i class="bi bi-plus-lg me-1"></i>Despesa
        </a>
        <a href="/lancamentos/criar?tipo=transferencia" class="btn btn-info">
            <i class="bi bi-plus-lg me-1"></i>Transferência
        </a>
    </div>
</div>

<!-- Resumo do Mês -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-success bg-opacity-10">
            <div class="card-body">
                <p class="text-muted mb-1 small">Receitas</p>
                <h4 class="mb-0 text-success"><?= $simbolo_moeda ?> <?= number_format($resumo['receitas'], 2, ',', '.') ?></h4>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-danger bg-opacity-10">
            <div class="card-body">
                <p class="text-muted mb-1 small">Despesas</p>
                <h4 class="mb-0 text-danger"><?= $simbolo_moeda ?> <?= number_format($resumo['despesas'], 2, ',', '.') ?></h4>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-info bg-opacity-10">
            <div class="card-body">
                <p class="text-muted mb-1 small">Transferências</p>
                <h4 class="mb-0 text-info"><?= $simbolo_moeda ?> <?= number_format($resumo['transferencias'], 2, ',', '.') ?></h4>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm <?= $resumo['saldo'] >= 0 ? 'bg-success' : 'bg-danger' ?> bg-opacity-10">
            <div class="card-body">
                <p class="text-muted mb-1 small">Saldo do Mês</p>
                <h4 class="mb-0 <?= $resumo['saldo'] >= 0 ? 'text-success' : 'text-danger' ?>"><?= $simbolo_moeda ?> <?= number_format($resumo['saldo'], 2, ',', '.') ?></h4>
            </div>
        </div>
    </div>
</div>

<!-- Filtros -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="/lancamentos" class="row g-3 align-items-end">
            <input type="hidden" name="mes" value="<?= $mes_atual ?>">
            <input type="hidden" name="ano" value="<?= $ano_atual ?>">

            <div class="col-md-3">
                <label for="mes" class="form-label">Mês</label>
                <select class="form-select" id="mes" name="mes">
                    <?php foreach ($meses as $num => $nome): ?>
                        <option value="<?= $num ?>" <?= $mes_atual == $num ? 'selected' : '' ?>><?= $nome ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label for="ano" class="form-label">Ano</label>
                <select class="form-select" id="ano" name="ano">
                    <?php for ($a = date('Y'); $a >= 2020; $a--): ?>
                        <option value="<?= $a ?>" <?= $ano_atual == $a ? 'selected' : '' ?>><?= $a ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label for="tipo" class="form-label">Tipo</label>
                <select class="form-select" id="tipo" name="tipo">
                    <option value="">Todos</option>
                    <option value="receita" <?= $tipo_filtro === 'receita' ? 'selected' : '' ?>>Receita</option>
                    <option value="despesa" <?= $tipo_filtro === 'despesa' ? 'selected' : '' ?>>Despesa</option>
                    <option value="transferencia" <?= $tipo_filtro === 'transferencia' ? 'selected' : '' ?>>Transferência</option>
                </select>
            </div>
            <div class="col-md-2">
                <label for="conta_id" class="form-label">Conta</label>
                <select class="form-select" id="conta_id" name="conta_id">
                    <option value="">Todas</option>
                    <?php foreach ($contas as $conta): ?>
                        <option value="<?= $conta['id'] ?>" <?= $conta_filtro == $conta['id'] ? 'selected' : '' ?>><?= htmlspecialchars($conta['nome']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label for="categoria_id" class="form-label">Categoria</label>
                <select class="form-select" id="categoria_id" name="categoria_id">
                    <option value="">Todas</option>
                    <?php foreach ($categorias_receita as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= $categoria_filtro == $cat['id'] ? 'selected' : '' ?>><?= htmlspecialchars($cat['nome']) ?></option>
                    <?php endforeach; ?>
                    <?php foreach ($categorias_despesa as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= $categoria_filtro == $cat['id'] ? 'selected' : '' ?>><?= htmlspecialchars($cat['nome']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-1">
                <button type="submit" class="btn btn-primary w-100">Filtrar</button>
            </div>
        </form>
    </div>
</div>

<!-- Lista de Lançamentos -->
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <?php if (!empty($lancamentos)): ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0" id="tabelaLancamentos">
                    <thead class="table-light">
                        <tr>
                            <th>Data</th>
                            <th>Descrição</th>
                            <th>Categoria</th>
                            <th>Conta</th>
                            <th>Tipo</th>
                            <th class="text-end">Valor</th>
                            <th class="text-end">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($lancamentos as $lancamento): ?>
                            <?php
                            $tipoClass = match ($lancamento['tipo']) {
                                'receita' => 'success',
                                'despesa' => 'danger',
                                'transferencia' => 'info',
                                default => 'secondary'
                            };
                            $tipoIcon = match ($lancamento['tipo']) {
                                'receita' => 'bi-arrow-down-circle',
                                'despesa' => 'bi-arrow-up-circle',
                                'transferencia' => 'bi-arrow-left-right',
                                default => 'bi-question-circle'
                            };
                            $tipoLabel = match ($lancamento['tipo']) {
                                'receita' => 'Receita',
                                'despesa' => 'Despesa',
                                'transferencia' => 'Transferência',
                                default => $lancamento['tipo']
                            };
                            ?>
                            <tr>
                                <td><?= date('d/m/Y', strtotime($lancamento['data_lancamento'])) ?></td>
                                <td>
                                    <strong><?= htmlspecialchars($lancamento['descricao']) ?></strong>
                                    <?php if (!empty($lancamento['observacao'])): ?>
                                        <br><small class="text-muted"><?= htmlspecialchars($lancamento['observacao']) ?></small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($lancamento['categoria_nome']): ?>
                                        <span class="badge" style="background-color: <?= $lancamento['categoria_cor'] ?? '#6c757d' ?>">
                                            <i class="<?= $lancamento['categoria_icone'] ?? 'bi-tag' ?> me-1"></i>
                                            <?= htmlspecialchars($lancamento['categoria_nome']) ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($lancamento['conta_nome'] ?? 'Conta removida') ?></td>
                                <td>
                                    <span class="badge bg-<?= $tipoClass ?>">
                                        <i class="bi <?= $tipoIcon ?> me-1"></i><?= $tipoLabel ?>
                                    </span>
                                </td>
                                <td class="text-end fw-semibold text-<?= $tipoClass ?>">
                                    <?= $lancamento['tipo'] === 'receita' ? '+' : ($lancamento['tipo'] === 'despesa' ? '-' : '') ?>
                                    <?= $simbolo_moeda ?> <?= number_format($lancamento['valor'], 2, ',', '.') ?>
                                </td>
                                <td class="text-end">
                                    <div class="btn-group btn-group-sm">
                                        <a href="/lancamentos/editar/<?= $lancamento['id'] ?>" class="btn btn-outline-primary" title="Editar">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <button type="button" class="btn btn-outline-danger" onclick="confirmarExclusao('/lancamentos/excluir/<?= $lancamento['id'] ?>', 'Tem certeza que deseja excluir este lançamento?')" title="Excluir">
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
                <i class="bi bi-journal-x fs-1 text-muted"></i>
                <p class="text-muted mt-2">Nenhum lançamento encontrado para este período</p>
                <a href="/lancamentos/criar" class="btn btn-primary">Criar lançamento</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
$conteudo = ob_get_clean();
$scriptsExtra = '
<script>
$(document).ready(function() {
    $("#tabelaLancamentos").DataTable({
        language: {
            url: "//cdn.datatables.net/plug-ins/1.13.7/i18n/pt-BR.json"
        },
        pageLength: 15,
        order: [[0, "desc"]],
        columnDefs: [
            { orderable: false, targets: -1 }
        ]
    });
});
</script>
';
require_once __DIR__ . '/../layouts/app.php';
?>