<?php
$rotaAtual = 'relatorios';
ob_start();
?>

<head>
    <meta charset="UTF-8">
</head>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0"><i class="bi bi-calendar3 me-2 text-primary"></i>Relatório Anual</h1>
        <p class="text-muted">Visão geral do ano de <?= $ano_atual ?></p>
    </div>
    <a href="/relatorios" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Voltar
    </a>
</div>

<!-- Filtro de Ano -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="/relatorios/anual" class="row g-3 align-items-end">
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

<!-- Resumo Anual -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm bg-success bg-opacity-10">
            <div class="card-body text-center">
                <p class="text-muted mb-1 small">Total Receitas</p>
                <h4 class="mb-0 text-success"><?= $simbolo_moeda ?> <?= number_format($resumo_anual['receitas'], 2, ',', '.') ?></h4>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm bg-danger bg-opacity-10">
            <div class="card-body text-center">
                <p class="text-muted mb-1 small">Total Despesas</p>
                <h4 class="mb-0 text-danger"><?= $simbolo_moeda ?> <?= number_format($resumo_anual['despesas'], 2, ',', '.') ?></h4>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm <?= $resumo_anual['saldo'] >= 0 ? 'bg-success' : 'bg-danger' ?> bg-opacity-10">
            <div class="card-body text-center">
                <p class="text-muted mb-1 small">Saldo Anual</p>
                <h4 class="mb-0 <?= $resumo_anual['saldo'] >= 0 ? 'text-success' : 'text-danger' ?>"><?= $simbolo_moeda ?> <?= number_format($resumo_anual['saldo'], 2, ',', '.') ?></h4>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <!-- Gráfico Mensal -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-transparent border-0">
                <h5 class="mb-0"><i class="bi bi-bar-chart me-2"></i>Receitas vs Despesas por Mês</h5>
            </div>
            <div class="card-body">
                <canvas id="graficoMensal" height="300"></canvas>
            </div>
        </div>
    </div>

    <!-- Resumo por Mês -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-transparent border-0">
                <h5 class="mb-0">Detalhe por Mês</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Mês</th>
                                <th class="text-end">Receitas</th>
                                <th class="text-end">Despesas</th>
                                <th class="text-end">Saldo</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($dados_mensais as $mes => $dados): ?>
                                <tr>
                                    <td><?= $meses[$mes] ?></td>
                                    <td class="text-end text-success"><?= $simbolo_moeda ?> <?= number_format($dados['receitas'], 2, ',', '.') ?></td>
                                    <td class="text-end text-danger"><?= $simbolo_moeda ?> <?= number_format($dados['despesas'], 2, ',', '.') ?></td>
                                    <td class="text-end fw-semibold <?= $dados['saldo'] >= 0 ? 'text-success' : 'text-danger' ?>">
                                        <?= $simbolo_moeda ?> <?= number_format($dados['saldo'], 2, ',', '.') ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <tr class="table-light fw-bold">
                                <td>Total</td>
                                <td class="text-end text-success"><?= $simbolo_moeda ?> <?= number_format($resumo_anual['receitas'], 2, ',', '.') ?></td>
                                <td class="text-end text-danger"><?= $simbolo_moeda ?> <?= number_format($resumo_anual['despesas'], 2, ',', '.') ?></td>
                                <td class="text-end <?= $resumo_anual['saldo'] >= 0 ? 'text-success' : 'text-danger' ?>">
                                    <?= $simbolo_moeda ?> <?= number_format($resumo_anual['saldo'], 2, ',', '.') ?>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <!-- Top Categorias Despesas -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-transparent border-0">
                <h5 class="mb-0"><i class="bi bi-pie-chart me-2"></i>Top Despesas do Ano</h5>
            </div>
            <div class="card-body">
                <canvas id="graficoDespesasAnual" height="300"></canvas>
            </div>
        </div>
    </div>

    <!-- Top Categorias Receitas -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-transparent border-0">
                <h5 class="mb-0"><i class="bi bi-pie-chart-fill me-2"></i>Top Receitas do Ano</h5>
            </div>
            <div class="card-body">
                <canvas id="graficoReceitasAnual" height="300"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Evolução Patrimonial -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-transparent border-0">
        <h5 class="mb-0"><i class="bi bi-graph-up me-2"></i>Evolução Patrimonial</h5>
    </div>
    <div class="card-body">
        <canvas id="graficoEvolucaoPatrimonial" height="300"></canvas>
    </div>
</div>

<?php
$conteudo = ob_get_clean();
$scriptsExtra = '
<script>
document.addEventListener("DOMContentLoaded", function() {
    // Gráfico Mensal (Barras)
    const ctxMensal = document.getElementById("graficoMensal");
    if (ctxMensal) {
        const labels = Object.keys(' . json_encode($meses) . ').map(m => ' . json_encode($meses) . '[parseInt(m)]);
        const dadosMensais = ' . json_encode($dados_mensais) . ';
        const receitas = labels.map((_, i) => parseFloat(dadosMensais[i+1]?.receitas || 0));
        const despesas = labels.map((_, i) => parseFloat(dadosMensais[i+1]?.despesas || 0));
        
        new Chart(ctxMensal, {
            type: "bar",
            data: {
                labels: labels,
                datasets: [
                    {
                        label: "Receitas",
                        data: receitas,
                        backgroundColor: "rgba(25, 135, 84, 0.8)",
                        borderColor: "#198754",
                        borderWidth: 1
                    },
                    {
                        label: "Despesas",
                        data: despesas,
                        backgroundColor: "rgba(220, 53, 69, 0.8)",
                        borderColor: "#dc3545",
                        borderWidth: 1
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

    // Gráfico Despesas Anual
    const ctxDespesasAnual = document.getElementById("graficoDespesasAnual");
    if (ctxDespesasAnual) {
        const dadosDespesas = ' . json_encode($gastos_por_categoria) . ';
        new Chart(ctxDespesasAnual, {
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

    // Gráfico Receitas Anual
    const ctxReceitasAnual = document.getElementById("graficoReceitasAnual");
    if (ctxReceitasAnual) {
        const dadosReceitas = ' . json_encode($receitas_por_categoria) . ';
        new Chart(ctxReceitasAnual, {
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