<?php
$rotaAtual = 'relatorios';
ob_start();
?>

<head>
    <meta charset="UTF-8">
</head>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0"><i class="bi bi-graph-up me-2 text-primary"></i>Evolução Patrimonial</h1>
        <p class="text-muted">Acompanhe a evolução do seu patrimônio ao longo do tempo</p>
    </div>
    <a href="/relatorios" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Voltar
    </a>
</div>

<!-- Filtro de Período -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="/relatorios/evolucao" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label for="meses" class="form-label">Período (meses)</label>
                <select class="form-select" id="meses" name="meses">
                    <option value="6" <?= $meses_periodo == 6 ? 'selected' : '' ?>>Últimos 6 meses</option>
                    <option value="12" <?= $meses_periodo == 12 ? 'selected' : '' ?>>Últimos 12 meses</option>
                    <option value="24" <?= $meses_periodo == 24 ? 'selected' : '' ?>>Últimos 24 meses</option>
                    <option value="36" <?= $meses_periodo == 36 ? 'selected' : '' ?>>Últimos 36 meses</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Filtrar</button>
            </div>
        </form>
    </div>
</div>

<!-- Gráfico Principal -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-transparent border-0">
        <h5 class="mb-0"><i class="bi bi-graph-up me-2"></i>Evolução Patrimonial (<?= $meses_periodo ?> meses)</h5>
    </div>
    <div class="card-body">
        <canvas id="graficoEvolucaoPatrimonial" height="350"></canvas>
    </div>
</div>

<!-- Resumo Estatístico -->
<div class="row g-3 mb-4">
    <?php if (!empty($evolucao_patrimonial)): ?>
        <?php
        $totalReceitas = array_sum(array_column($evolucao_patrimonial, 'receitas'));
        $totalDespesas = array_sum(array_column($evolucao_patrimonial, 'despesas'));
        $saldoPeriodo = $totalReceitas - $totalDespesas;
        $mediaReceitas = $totalReceitas / count($evolucao_patrimonial);
        $mediaDespesas = $totalDespesas / count($evolucao_patrimonial);
        $melhorMes = null;
        $piorMes = null;
        $maiorSaldo = -INF;
        $menorSaldo = INF;

        foreach ($evolucao_patrimonial as $mes) {
            $saldo = (float)$mes['saldo'];
            if ($saldo > $maiorSaldo) {
                $maiorSaldo = $saldo;
                $melhorMes = $mes;
            }
            if ($saldo < $menorSaldo) {
                $menorSaldo = $saldo;
                $piorMes = $mes;
            }
        }
        ?>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-success bg-opacity-10">
                <div class="card-body text-center">
                    <p class="text-muted mb-1 small">Total Receitas</p>
                    <h4 class="mb-0 text-success"><?= $simbolo_moeda ?> <?= number_format($totalReceitas, 2, ',', '.') ?></h4>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-danger bg-opacity-10">
                <div class="card-body text-center">
                    <p class="text-muted mb-1 small">Total Despesas</p>
                    <h4 class="mb-0 text-danger"><?= $simbolo_moeda ?> <?= number_format($totalDespesas, 2, ',', '.') ?></h4>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm <?= $saldoPeriodo >= 0 ? 'bg-success' : 'bg-danger' ?> bg-opacity-10">
                <div class="card-body text-center">
                    <p class="text-muted mb-1 small">Saldo do Período</p>
                    <h4 class="mb-0 <?= $saldoPeriodo >= 0 ? 'text-success' : 'text-danger' ?>"><?= $simbolo_moeda ?> <?= number_format($saldoPeriodo, 2, ',', '.') ?></h4>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-info bg-opacity-10">
                <div class="card-body text-center">
                    <p class="text-muted mb-1 small">Meses Analisados</p>
                    <h4 class="mb-0 text-info"><?= count($evolucao_patrimonial) ?></h4>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Detalhes por Mês -->
<?php if (!empty($evolucao_patrimonial)): ?>
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-transparent border-0">
            <h5 class="mb-0">Detalhamento Mensal</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0" id="tabelaEvolucao">
                    <thead class="table-light">
                        <tr>
                            <th>Mês</th>
                            <th class="text-end">Receitas</th>
                            <th class="text-end">Despesas</th>
                            <th class="text-end">Saldo</th>
                            <th class="text-end">Economia %</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($evolucao_patrimonial as $mes): ?>
                            <?php
                            $receitas = (float)$mes['receitas'];
                            $despesas = (float)$mes['despesas'];
                            $saldo = (float)$mes['saldo'];
                            $economia = $receitas > 0 ? ($saldo / $receitas) * 100 : 0;
                            $nomesMeses = [1 => 'Janeiro', 2 => 'Fevereiro', 3 => 'Março', 4 => 'Abril', 5 => 'Maio', 6 => 'Junho', 7 => 'Julho', 8 => 'Agosto', 9 => 'Setembro', 10 => 'Outubro', 11 => 'Novembro', 12 => 'Dezembro'];
                            $partes = explode('-', $mes['mes']);
                            $labelMes = ($nomesMeses[(int)$partes[1]] ?? $mes['mes']) . '/' . $partes[0];
                            ?>
                            <tr>
                                <td><?= $labelMes ?></td>
                                <td class="text-end text-success"><?= $simbolo_moeda ?> <?= number_format($receitas, 2, ',', '.') ?></td>
                                <td class="text-end text-danger"><?= $simbolo_moeda ?> <?= number_format($despesas, 2, ',', '.') ?></td>
                                <td class="text-end fw-semibold <?= $saldo >= 0 ? 'text-success' : 'text-danger' ?>">
                                    <?= $simbolo_moeda ?> <?= number_format($saldo, 2, ',', '.') ?>
                                </td>
                                <td class="text-end <?= $economia >= 20 ? 'text-success' : ($economia >= 0 ? 'text-warning' : 'text-danger') ?>">
                                    <?= number_format($economia, 1) ?>%
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <tr class="table-light fw-bold">
                            <td>Totais / Médias</td>
                            <td class="text-end text-success"><?= $simbolo_moeda ?> <?= number_format($totalReceitas, 2, ',', '.') ?></td>
                            <td class="text-end text-danger"><?= $simbolo_moeda ?> <?= number_format($totalDespesas, 2, ',', '.') ?></td>
                            <td class="text-end <?= $saldoPeriodo >= 0 ? 'text-success' : 'text-danger' ?>">
                                <?= $simbolo_moeda ?> <?= number_format($saldoPeriodo, 2, ',', '.') ?>
                            </td>
                            <td class="text-end">
                                <?= $totalReceitas > 0 ? number_format(($saldoPeriodo / $totalReceitas) * 100, 1) : 0 ?>%
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php else: ?>
    <div class="text-center py-5">
        <i class="bi bi-graph-up fs-1 text-muted"></i>
        <p class="text-muted mt-2">Nenhum dado de evolução patrimonial encontrado</p>
        <p class="text-muted">Cadastre lançamentos para ver a evolução</p>
    </div>
<?php endif; ?>

<?php
$conteudo = ob_get_clean();
$scriptsExtra = '
<script>
document.addEventListener("DOMContentLoaded", function() {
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
                        tension: 0.3,
                        pointBackgroundColor: "#198754"
                    },
                    {
                        label: "Despesas",
                        data: despesas,
                        borderColor: "#dc3545",
                        backgroundColor: "rgba(220, 53, 69, 0.1)",
                        fill: true,
                        tension: 0.3,
                        pointBackgroundColor: "#dc3545"
                    },
                    {
                        label: "Saldo Acumulado",
                        data: saldo,
                        borderColor: "#0d6efd",
                        backgroundColor: "rgba(13, 110, 253, 0.1)",
                        fill: true,
                        tension: 0.3,
                        pointBackgroundColor: "#0d6efd",
                        borderWidth: 3
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: "index",
                    intersect: false
                },
                plugins: {
                    legend: { position: "bottom" },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.dataset.label + ": " + new Intl.NumberFormat("pt-BR", { style: "currency", currency: "BRL" }).format(context.raw);
                            }
                        }
                    }
                },
                scales: {
                    y: { 
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return new Intl.NumberFormat("pt-BR", { style: "currency", currency: "BRL", minimumFractionDigits: 0 }).format(value);
                            }
                        }
                    }
                }
            }
        });
    }

    $("#tabelaEvolucao").DataTable({
        language: {
            url: "//cdn.datatables.net/plug-ins/1.13.7/i18n/pt-BR.json"
        },
        pageLength: 24,
        order: [[0, "desc"]]
    });
});
</script>
';
require_once __DIR__ . '/../layouts/app.php';
?>