<?php
$rotaAtual = 'relatorios';
ob_start();
?>

<head>
    <meta charset="UTF-8">
</head>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0"><i class="bi bi-graph-up me-2 text-primary"></i>Relatórios</h1>
        <p class="text-muted">Análise detalhada das suas finanças</p>
    </div>
    <div class="btn-group">
        <a href="/relatorios/anual" class="btn btn-outline-primary">Anual</a>
        <a href="/relatorios/categoria" class="btn btn-outline-primary">Por Categoria</a>
        <a href="/relatorios/evolucao" class="btn btn-outline-primary">Evolução</a>
    </div>
</div>

<!-- Filtro de Período -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="/relatorios" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label for="mes" class="form-label">Mês</label>
                <select class="form-select" id="mes" name="mes">
                    <?php foreach ($meses as $num => $nome): ?>
                        <option value="<?= $num ?>" <?= $mes_atual == $num ? 'selected' : '' ?>><?= $nome ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label for="ano" class="form-label">Ano</label>
                <select class="form-select" id="ano" name="ano">
                    <?php for ($a = date('Y'); $a >= 2020; $a--): ?>
                        <option value="<?= $a ?>" <?= $ano_atual == $a ? 'selected' : '' ?>><?= $a ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Filtrar</button>
            </div>
        </form>
    </div>
</div>

<!-- Resumo do Mês -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-success bg-opacity-10">
            <div class="card-body text-center">
                <p class="text-muted mb-1 small">Receitas</p>
                <h4 class="mb-0 text-success"><?= $simbolo_moeda ?> <?= number_format($resumo_mensal['receitas'], 2, ',', '.') ?></h4>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-danger bg-opacity-10">
            <div class="card-body text-center">
                <p class="text-muted mb-1 small">Despesas</p>
                <h4 class="mb-0 text-danger"><?= $simbolo_moeda ?> <?= number_format($resumo_mensal['despesas'], 2, ',', '.') ?></h4>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-info bg-opacity-10">
            <div class="card-body text-center">
                <p class="text-muted mb-1 small">Transferências</p>
                <h4 class="mb-0 text-info"><?= $simbolo_moeda ?> <?= number_format($resumo_mensal['transferencias'], 2, ',', '.') ?></h4>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm <?= $resumo_mensal['saldo'] >= 0 ? 'bg-success' : 'bg-danger' ?> bg-opacity-10">
            <div class="card-body text-center">
                <p class="text-muted mb-1 small">Saldo</p>
                <h4 class="mb-0 <?= $resumo_mensal['saldo'] >= 0 ? 'text-success' : 'text-danger' ?>"><?= $simbolo_moeda ?> <?= number_format($resumo_mensal['saldo'], 2, ',', '.') ?></h4>
                <small class="text-muted"><?= number_format($resumo_mensal['economia'], 1) ?>% economia</small>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <!-- Gráfico Despesas por Categoria -->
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
    <!-- Evolução Patrimonial -->
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-transparent border-0">
                <h5 class="mb-0"><i class="bi bi-graph-up me-2"></i>Evolução Patrimonial (12 meses)</h5>
            </div>
            <div class="card-body">
                <canvas id="graficoEvolucaoPatrimonial" height="300"></canvas>
            </div>
        </div>
    </div>

    <!-- Saldos das Contas -->
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-transparent border-0">
                <h5 class="mb-0"><i class="bi bi-wallet me-2"></i>Variação das Contas no Período</h5>
            </div>
            <div class="card-body">
                <?php if (!empty($saldos_contas)): ?>
                    <div class="table-responsive">
                        <table class="table table-sm mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Conta</th>
                                    <th class="text-end">Inicial</th>
                                    <th class="text-end">Final</th>
                                    <th class="text-end">Variação</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($saldos_contas as $conta): ?>
                                    <?php $variacao = $conta['variacao']; ?>
                                    <tr>
                                        <td><?= htmlspecialchars($conta['nome']) ?></td>
                                        <td class="text-end"><?= $simbolo_moeda ?> <?= number_format($conta['saldo_inicial'], 2, ',', '.') ?></td>
                                        <td class="text-end"><?= $simbolo_moeda ?> <?= number_format($conta['saldo_final'], 2, ',', '.') ?></td>
                                        <td class="text-end fw-semibold <?= $variacao >= 0 ? 'text-success' : 'text-danger' ?>">
                                            <?= $variacao >= 0 ? '+' : '' ?>
                                            <?= $simbolo_moeda ?> <?= number_format($variacao, 2, ',', '.') ?>
                                        </td>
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
</div>

<?php
$conteudo = ob_get_clean();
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