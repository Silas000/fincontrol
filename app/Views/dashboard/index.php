<?php
$rotaAtual = 'dashboard';
ob_start();
?>
<meta charset="UTF-8">
<div class="row mb-4">
    <div class="col-12">
        <h1 class="h3 mb-0"><i class="bi bi-speedometer2 me-2 text-primary"></i>Dashboard</h1>
        <p class="text-muted">Visão geral das suas finanças</p>
    </div>
</div>

<!-- Cards Resumo -->
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1 small">Saldo Total</p>
                        <h3 class="mb-0 fw-bold"><?= $simbolo_moeda ?> <?= number_format($saldo_total, 2, ',', '.') ?></h3>
                    </div>
                    <div class="bg-primary bg-opacity-10 rounded-circle p-3">
                        <i class="bi bi-wallet2 text-primary fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1 small">Receitas do Mês</p>
                        <h3 class="mb-0 fw-bold text-success"><?= $simbolo_moeda ?> <?= number_format($resumo_mensal['receitas'], 2, ',', '.') ?></h3>
                    </div>
                    <div class="bg-success bg-opacity-10 rounded-circle p-3">
                        <i class="bi bi-arrow-down-circle text-success fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1 small">Despesas do Mês</p>
                        <h3 class="mb-0 fw-bold text-danger"><?= $simbolo_moeda ?> <?= number_format($resumo_mensal['despesas'], 2, ',', '.') ?></h3>
                    </div>
                    <div class="bg-danger bg-opacity-10 rounded-circle p-3">
                        <i class="bi bi-arrow-up-circle text-danger fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1 small">Economia do Mês</p>
                        <h3 class="mb-0 fw-bold <?= $resumo_mensal['saldo'] >= 0 ? 'text-success' : 'text-danger' ?>">
                            <?= $simbolo_moeda ?> <?= number_format($resumo_mensal['saldo'], 2, ',', '.') ?>
                        </h3>
                        <small class="text-muted"><?= number_format($resumo_mensal['economia'], 1) ?>% de economia</small>
                    </div>
                    <div class="<?= $resumo_mensal['saldo'] >= 0 ? 'bg-success' : 'bg-danger' ?> bg-opacity-10 rounded-circle p-3">
                        <i class="bi bi-piggy-bank <?= $resumo_mensal['saldo'] >= 0 ? 'text-success' : 'text-danger' ?> fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <!-- Saldos por Tipo de Conta -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-transparent border-0">
                <h5 class="mb-0"><i class="bi bi-credit-card me-2"></i>Saldos por Tipo</h5>
            </div>
            <div class="card-body">
                <?php if (!empty($saldos_por_tipo)): ?>
                    <div class="table-responsive">
                        <table class="table table-sm mb-0">
                            <tbody>
                                <?php foreach ($saldos_por_tipo as $tipo => $saldo): ?>
                                    <?php
                                    $labels = [
                                        'carteira' => 'Carteira',
                                        'conta_corrente' => 'Conta Corrente',
                                        'poupanca' => 'Poupança',
                                        'investimento' => 'Investimentos',
                                        'cartao_credito' => 'Cartão de Crédito',
                                        'outro' => 'Outros'
                                    ];
                                    ?>
                                    <tr>
                                        <td class="ps-0"><?= $labels[$tipo] ?? ucfirst($tipo) ?></td>
                                        <td class="pe-0 text-end fw-semibold"><?= $simbolo_moeda ?> <?= number_format($saldo, 2, ',', '.') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-muted text-center mb-0">Nenhuma conta cadastrada</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Últimos Lançamentos -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-transparent border-0 d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-clock-history me-2"></i>Últimos Lançamentos</h5>
                <a href="/lancamentos" class="btn btn-sm btn-outline-primary">Ver todos</a>
            </div>
            <div class="card-body p-0">
                <?php if (!empty($ultimos_lancamentos)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Data</th>
                                    <th>Descrição</th>
                                    <th>Categoria</th>
                                    <th>Conta</th>
                                    <th class="text-end">Valor</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($ultimos_lancamentos as $lancamento): ?>
                                    <tr>
                                        <td><?= date('d/m/Y', strtotime($lancamento['data_lancamento'])) ?></td>
                                        <td><?= htmlspecialchars($lancamento['descricao']) ?></td>
                                        <td>
                                            <?php if ($lancamento['categoria_nome']): ?>
                                                <span class="badge" style="background-color: <?= $lancamento['categoria_cor'] ?? '#6c757d' ?>">
                                                    <i class="<?= $lancamento['categoria_icone'] ?? 'bi-tag' ?> me-1"></i>
                                                    <?= htmlspecialchars($lancamento['categoria_nome']) ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="text-muted">Transferência</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= htmlspecialchars($lancamento['conta_nome'] ?? 'Conta removida') ?></td>
                                        <td class="text-end fw-semibold <?= $lancamento['tipo'] === 'receita' ? 'text-success' : ($lancamento['tipo'] === 'despesa' ? 'text-danger' : 'text-info') ?>">
                                            <?= $lancamento['tipo'] === 'receita' ? '+' : ($lancamento['tipo'] === 'despesa' ? '-' : '') ?>
                                            <?= $simbolo_moeda ?> <?= number_format($lancamento['valor'], 2, ',', '.') ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5">
                        <i class="bi bi-journal-x fs-1 text-muted"></i>
                        <p class="text-muted mt-2">Nenhum lançamento encontrado</p>
                        <a href="/lancamentos/criar" class="btn btn-primary">Criar primeiro lançamento</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <!-- Gráfico Gastos por Categoria -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-transparent border-0">
                <h5 class="mb-0"><i class="bi bi-pie-chart me-2"></i>Despesas por Categoria</h5>
            </div>
            <div class="card-body">
                <canvas id="graficoDespesasCategoria" height="300"></canvas>
            </div>
        </div>
    </div>

    <!-- Gráfico Receitas por Categoria -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-transparent border-0">
                <h5 class="mb-0"><i class="bi bi-pie-chart-fill me-2"></i>Receitas por Categoria</h5>
            </div>
            <div class="card-body">
                <canvas id="graficoReceitasCategoria" height="300"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <!-- Metas Financeiras -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-transparent border-0 d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-bullseye me-2"></i>Metas Financeiras</h5>
                <a href="/metas" class="btn btn-sm btn-outline-primary">Ver todas</a>
            </div>
            <div class="card-body">
                <?php if (!empty($metas)): ?>
                    <?php foreach ($metas as $meta): ?>
                        <?php
                        $progresso = isset($meta['percentual']) ? $meta['percentual'] : 0;
                        $concluida = isset($meta['concluida']) ? $meta['concluida'] : false;
                        ?>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <div>
                                    <span class="fw-medium"><?= htmlspecialchars($meta['nome']) ?></span>
                                    <?php if ($concluida): ?>
                                        <span class="badge bg-success ms-2">Concluída</span>
                                    <?php endif; ?>
                                </div>
                                <small><?= $simbolo_moeda ?> <?= number_format($meta['valor_atual'] ?? 0, 2, ',', '.') ?> / <?= $simbolo_moeda ?> <?= number_format($meta['valor_alvo'] ?? 0, 2, ',', '.') ?></small>
                            </div>
                            <div class="progress" style="height: 8px;">
                                <div class="progress-bar" style="background-color: <?= $meta['cor'] ?? '#198754' ?>; width: <?= min(100, $progresso) ?>%;" role="progressbar"></div>
                            </div>
                            <small class="text-muted"><?= number_format($progresso, 1) ?>% - até <?= date('d/m/Y', strtotime($meta['data_fim'])) ?></small>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center py-4">
                        <i class="bi bi-flag fs-1 text-muted"></i>
                        <p class="text-muted mt-2">Nenhuma meta cadastrada</p>
                        <a href="/metas/criar" class="btn btn-success">Criar primeira meta</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Evolução Patrimonial -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-transparent border-0">
                <h5 class="mb-0"><i class="bi bi-graph-up me-2"></i>Evolução Patrimonial (12 meses)</h5>
            </div>
            <div class="card-body">
                <canvas id="graficoEvolucaoPatrimonial" height="300"></canvas>
            </div>
        </div>
    </div>
</div>

<?php
$conteudo = ob_get_clean();
$estilosExtra = '';
$scriptsExtra = '
<script>
document.addEventListener("DOMContentLoaded", function() {
    // Gráfico Despesas por Categoria
    const ctxDespesas = document.getElementById("graficoDespesasCategoria");
    if (ctxDespesas) {
        const dadosDespesas = ' . json_encode($gastos_por_categoria) . ';
        new Chart(ctxDespesas, {
            type: "doughnut",
            data: {
                labels: dadosDespesas.map(d => d.nome),
                datasets: [{
                    data: dadosDespesas.map(d => parseFloat(d.total)),
                    backgroundColor: dadosDespesas.map(d => d.cor),
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: "bottom",
                        labels: { padding: 15, usePointStyle: true }
                    }
                }
            }
        });
    }

    // Gráfico Receitas por Categoria
    const ctxReceitas = document.getElementById("graficoReceitasCategoria");
    if (ctxReceitas) {
        const dadosReceitas = ' . json_encode($receitas_por_categoria) . ';
        new Chart(ctxReceitas, {
            type: "doughnut",
            data: {
                labels: dadosReceitas.map(d => d.nome),
                datasets: [{
                    data: dadosReceitas.map(d => parseFloat(d.total)),
                    backgroundColor: dadosReceitas.map(d => d.cor),
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: "bottom",
                        labels: { padding: 15, usePointStyle: true }
                    }
                }
            }
        });
    }

    // Gráfico Evolução Patrimonial
    const ctxEvolucao = document.getElementById("graficoEvolucaoPatrimonial");
    if (ctxEvolucao) {
        const dadosEvolucao = ' . json_encode($evolucao_patrimonial) . ';
        const labels = dadosEvolucao.map(d => {
            const [ano, mes] = d.mes.split("-");
            return new Date(ano, mes - 1).toLocaleDateString("pt-BR", { month: "short", year: "2-digit" });
        });
        const receitas = dadosEvolucao.map(d => parseFloat(d.receitas));
        const despesas = dadosEvolucao.map(d => parseFloat(d.despesas));
        const saldo = dadosEvolucao.map(d => parseFloat(d.saldo));
        
        new Chart(ctxEvolucao, {
            type: "line",
            data: {
                labels: labels,
                datasets: [
                    {
                        label: "Receitas",
                        data: receitas,
                        borderColor: "#198754",
                        backgroundColor: "rgba(25, 135, 84, 0.1)",
                        fill: true,
                        tension: 0.3
                    },
                    {
                        label: "Despesas",
                        data: despesas,
                        borderColor: "#dc3545",
                        backgroundColor: "rgba(220, 53, 69, 0.1)",
                        fill: true,
                        tension: 0.3
                    },
                    {
                        label: "Saldo",
                        data: saldo,
                        borderColor: "#0d6efd",
                        backgroundColor: "rgba(13, 110, 253, 0.1)",
                        fill: true,
                        tension: 0.3
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: "bottom" }
                },
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    }
});
</script>
';
require_once __DIR__ . '/../layouts/app.php';
?>