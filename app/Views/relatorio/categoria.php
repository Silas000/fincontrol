<?php
$rotaAtual = 'relatorios';
ob_start();
?>

<head>
    <meta charset="UTF-8">
</head>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0"><i class="bi bi-tags me-2 text-primary"></i>Relatório por Categoria</h1>
        <p class="text-muted">Análise detalhada por categoria</p>
    </div>
    <a href="/relatorios" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Voltar
    </a>
</div>

<!-- Filtros -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="/relatorios/categoria" class="row g-3 align-items-end">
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
            <div class="col-md-3">
                <label for="tipo" class="form-label">Tipo</label>
                <select class="form-select" id="tipo" name="tipo">
                    <option value="despesa" <?= $tipo === 'despesa' ? 'selected' : '' ?>>Despesas</option>
                    <option value="receita" <?= $tipo === 'receita' ? 'selected' : '' ?>>Receitas</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Filtrar</button>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-4">
    <!-- Gráfico -->
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-transparent border-0">
                <h5 class="mb-0"><i class="bi bi-pie-chart me-2"></i><?= $tipo === 'despesa' ? 'Despesas' : 'Receitas' ?> por Categoria</h5>
            </div>
            <div class="card-body">
                <canvas id="graficoCategoria" height="350"></canvas>
            </div>
        </div>
    </div>

    <!-- Tabela Detalhada -->
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-transparent border-0">
                <h5 class="mb-0">Detalhamento</h5>
            </div>
            <div class="card-body p-0">
                <?php if (!empty($gastos_por_categoria)): ?>
                    <?php
                    $total = array_sum(array_column($gastos_por_categoria, 'total'));
                    ?>
                    <div class="table-responsive">
                        <table class="table table-sm mb-0" id="tabelaCategoria">
                            <thead class="table-light">
                                <tr>
                                    <th>Categoria</th>
                                    <th class="text-end">Valor</th>
                                    <th class="text-end">%</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($gastos_por_categoria as $gasto): ?>
                                    <?php $percentual = $total > 0 ? ($gasto['total'] / $total) * 100 : 0; ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 28px; height: 28px; background-color: <?= $gasto['cor'] ?>20;">
                                                    <i class="<?= $gasto['icone'] ?>" style="color: <?= $gasto['cor'] ?>; font-size: 0.8rem;"></i>
                                                </div>
                                                <span><?= htmlspecialchars($gasto['nome']) ?></span>
                                            </div>
                                        </td>
                                        <td class="text-end"><?= $simbolo_moeda ?> <?= number_format($gasto['total'], 2, ',', '.') ?></td>
                                        <td class="text-end"><?= number_format($percentual, 1) ?>%</td>
                                    </tr>
                                <?php endforeach; ?>
                                <tr class="table-light fw-bold">
                                    <td>Total</td>
                                    <td class="text-end"><?= $simbolo_moeda ?> <?= number_format($total, 2, ',', '.') ?></td>
                                    <td class="text-end">100%</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5">
                        <i class="bi bi-tag fs-1 text-muted"></i>
                        <p class="text-muted mt-2">Nenhum dado para este período</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Evolução da categoria ao longo dos meses (se houver dados) -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-transparent border-0">
        <h5 class="mb-0"><i class="bi bi-graph-up me-2"></i>Evolução Mensal das Categorias (Ano <?= $ano_atual ?>)</h5>
    </div>
    <div class="card-body">
        <canvas id="graficoEvolucaoCategoria" height="300"></canvas>
    </div>
</div>

<?php
$conteudo = ob_get_clean();

// Preparar dados para evolução mensal das categorias
$dadosEvolucaoCategoria = [];
foreach ($categorias as $cat) {
    $dadosEvolucaoCategoria[$cat['id']] = [
        'nome' => $cat['nome'],
        'cor' => $cat['cor'],
        'valores' => []
    ];
    for ($m = 1; $m <= 12; $m++) {
        $dataInicio = sprintf("%04d-%02d-01", $ano_atual, $m);
        $dataFim = date("Y-m-t", strtotime($dataInicio));
        $sql = "SELECT SUM(valor) as total FROM lancamentos WHERE categoria_id = ? AND data_lancamento >= ? AND data_lancamento <= ?";
        // Vamos buscar via JS/AJAX ou pré-calcular
        $dadosEvolucaoCategoria[$cat['id']]['valores'][] = 0; // placeholder
    }
}

$scriptsExtra = '
<script>
document.addEventListener("DOMContentLoaded", function() {
    // Gráfico Categoria (Pizza)
    const ctxCategoria = document.getElementById("graficoCategoria");
    if (ctxCategoria) {
        const dadosCategoria = ' . json_encode($gastos_por_categoria) . ';
        new Chart(ctxCategoria, {
            type: "doughnut",
            data: {
                labels: dadosCategoria.map(d => d.nome),
                datasets: [{
                    data: dadosCategoria.map(d => parseFloat(d.total)),
                    backgroundColor: dadosCategoria.map(d => d.cor),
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

    // Gráfico Evolução Categoria (Linhas)
    const ctxEvolucaoCat = document.getElementById("graficoEvolucaoCategoria");
    if (ctxEvolucaoCat) {
        const mesesLabels = ["Jan", "Fev", "Mar", "Abr", "Mai", "Jun", "Jul", "Ago", "Set", "Out", "Nov", "Dez"];
        const categorias = ' . json_encode($categorias) . ';
        
        // Buscar dados de evolução via fetch
        fetch("/api/evolucao-categoria?ano=' . $ano_atual . '&tipo=' . $tipo . '")
            .then(res => res.json())
            .then(data => {
                const datasets = categorias.map((cat, index) => {
                    const valores = data[cat.id] || Array(12).fill(0);
                    return {
                        label: cat.nome,
                        data: valores,
                        borderColor: cat.cor,
                        backgroundColor: cat.cor + "20",
                        fill: false,
                        tension: 0.3,
                        pointRadius: 3
                    };
                });

                new Chart(ctxEvolucaoCat, {
                    type: "line",
                    data: {
                        labels: mesesLabels,
                        datasets: datasets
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
            })
            .catch(() => {
                // Fallback se API não existir
                const datasets = categorias.map((cat, index) => ({
                    label: cat.nome,
                    data: Array(12).fill(0),
                    borderColor: cat.cor,
                    backgroundColor: cat.cor + "20",
                    fill: false,
                    tension: 0.3
                }));

                new Chart(ctxEvolucaoCat, {
                    type: "line",
                    data: { labels: mesesLabels, datasets: datasets },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { position: "bottom" } },
                        scales: { y: { beginAtZero: true } }
                    }
                });
            });
    }
});
</script>
';
require_once __DIR__ . '/../layouts/app.php';
?>