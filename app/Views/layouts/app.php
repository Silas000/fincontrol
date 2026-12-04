<?php
$mesesPtBr = [1 => 'Janeiro', 2 => 'Fevereiro', 3 => 'Março', 4 => 'Abril', 5 => 'Maio', 6 => 'Junho', 7 => 'Julho', 8 => 'Agosto', 9 => 'Setembro', 10 => 'Outubro', 11 => 'Novembro', 12 => 'Dezembro'];
$mesAtualNome = $mesesPtBr[(int)date('n')] ?? date('F');
$anoAtualCabecalho = date('Y');
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $titulo ?? 'FinControl' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= $basePath ?? '' ?>/css/app.css" rel="stylesheet">
    <?= $estilosExtra ?? '' ?>
</head>
<body>
    <div class="d-flex" id="wrapper">
        <!-- Sidebar -->
        <div class="bg-primary border-end" id="sidebar-wrapper" style="width: 260px; min-height: 100vh; background-color: #2F8A6A !important;">
            <div class="sidebar-heading border-bottom py-3 px-4" style="border-color: rgba(255,255,255,0.2) !important;">
                <h4 class="text-white mb-0"><i class="bi bi-wallet2 me-2"></i>FinControl</h4>
            </div>
            <div class="list-group list-group-flush px-3 pt-3">
                <a href="<?= $basePath ?? '' ?>/dashboard" class="list-group-item list-group-item-action bg-transparent border-0 text-white <?= (isset($rotaAtual) && $rotaAtual === 'dashboard') ? 'active' : '' ?>" style="--bs-list-group-active-bg: #1F6B52; --bs-list-group-active-color: #fff;">
                    <i class="bi bi-speedometer2 me-2"></i>Dashboard
                </a>
                <a href="<?= $basePath ?? '' ?>/contas" class="list-group-item list-group-item-action bg-transparent border-0 text-white <?= (isset($rotaAtual) && $rotaAtual === 'contas') ? 'active' : '' ?>" style="--bs-list-group-active-bg: #1F6B52; --bs-list-group-active-color: #fff;">
                    <i class="bi bi-wallet me-2"></i>Contas
                </a>
                <a href="<?= $basePath ?? '' ?>/lancamentos" class="list-group-item list-group-item-action bg-transparent border-0 text-white <?= (isset($rotaAtual) && $rotaAtual === 'lancamentos') ? 'active' : '' ?>" style="--bs-list-group-active-bg: #1F6B52; --bs-list-group-active-color: #fff;">
                    <i class="bi bi-journal-plus me-2"></i>Lançamentos
                </a>
                <a href="<?= $basePath ?? '' ?>/categorias" class="list-group-item list-group-item-action bg-transparent border-0 text-white <?= (isset($rotaAtual) && $rotaAtual === 'categorias') ? 'active' : '' ?>" style="--bs-list-group-active-bg: #1F6B52; --bs-list-group-active-color: #fff;">
                    <i class="bi bi-tags me-2"></i>Categorias
                </a>
                <a href="<?= $basePath ?? '' ?>/metas" class="list-group-item list-group-item-action bg-transparent border-0 text-white <?= (isset($rotaAtual) && $rotaAtual === 'metas') ? 'active' : '' ?>" style="--bs-list-group-active-bg: #1F6B52; --bs-list-group-active-color: #fff;">
                    <i class="bi bi-bullseye me-2"></i>Metas
                </a>
                <a href="<?= $basePath ?? '' ?>/relatorios" class="list-group-item list-group-item-action bg-transparent border-0 text-white <?= (isset($rotaAtual) && $rotaAtual === 'relatorios') ? 'active' : '' ?>" style="--bs-list-group-active-bg: #1F6B52; --bs-list-group-active-color: #fff;">
                    <i class="bi bi-graph-up me-2"></i>Relatórios
                </a>
            </div>
            <div class="dropdown px-3 pb-3 mt-auto">
                <button class="btn btn-outline-light w-100 dropdown-toggle d-flex align-items-center" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-person-circle me-2"></i>
                    <span>Administrador</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-dark w-100">
                    <li><a class="dropdown-item" href="<?= $basePath ?? '' ?>/alterar-senha"><i class="bi bi-key me-2"></i>Alterar Senha</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="<?= $basePath ?? '' ?>/logout"><i class="bi bi-box-arrow-right me-2"></i>Sair</a></li>
                </ul>
            </div>
        </div>

        <!-- Page Content -->
        <div id="page-content-wrapper" class="w-100" style="background-color: #F5F5F5; min-height: 100vh;">
            <nav class="navbar navbar-expand-lg navbar-light border-bottom" style="background-color: #FFFFFF; border-color: #EAEAEA !important;">
                <div class="container-fluid">
                    <button class="btn btn-outline-secondary" type="button" id="menu-toggle">
                        <i class="bi bi-list"></i>
                    </button>
                    <div class="ms-auto d-flex align-items-center gap-3">
                        <div class="btn-group">
                            <button class="btn btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="border-color: #2F8A6A; color: #2F8A6A;">
                                <i class="bi bi-calendar me-1"></i>
                                <span id="mesAnoAtual"><?= htmlspecialchars($mesAtualNome . '/' . $anoAtualCabecalho) ?></span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><h6 class="dropdown-header">Mês de Referência</h6></li>
                                <?php foreach ($mesesPtBr as $m => $nomeMes): ?>
                                    <li><a class="dropdown-item" href="?mes=<?= $m ?>&ano=<?= $anoAtualCabecalho ?>"><?= $nomeMes ?></a></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </nav>

            <div class="container-fluid px-4 py-4">
                <!-- Flash Messages -->
                <?php if (isset($sucesso) || (function_exists('obterFlashSucesso') && $sucesso = obterFlashSucesso())): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert" style="background-color: #A8D5C2; border-color: #2F8A6A; color: #1F6B52;">
                        <?= $sucesso ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if (isset($erro) || (function_exists('obterFlashErro') && $erro = obterFlashErro())): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?= $erro ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if (isset($aviso) || (function_exists('obterFlashAviso') && $aviso = obterFlashAviso())): ?>
                    <div class="alert alert-warning alert-dismissible fade show" role="alert" style="background-color: #FFF3CD; border-color: #D9A15B; color: #856404;">
                        <?= $aviso ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if (isset($info) || (function_exists('obterFlashInfo') && $info = obterFlashInfo())): ?>
                    <div class="alert alert-info alert-dismissible fade show" role="alert" style="background-color: #A8D5C2; border-color: #2F8A6A; color: #1F6B52;">
                        <?= $info ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?= $conteudo ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.1/dist/sweetalert2.all.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <script src="<?= $basePath ?? '' ?>/js/app.js"></script>
    <?= $scriptsExtra ?? '' ?>
</body>
</html>