<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $titulo ?? 'Login - FinControl' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= $basePath ?? '' ?>/css/app.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #2F8A6A 0%, #1F6B52 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 1rem 3rem rgba(0, 0, 0, 0.175);
        }
        .btn-primary {
            background-color: #2F8A6A;
            border-color: #2F8A6A;
        }
        .btn-primary:hover {
            background-color: #1F6B52;
            border-color: #1F6B52;
        }
        .input-group-text {
            background-color: #F5F5F5;
            border-color: #EAEAEA;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="card login-card">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <i class="bi bi-wallet2" style="font-size: 3rem; color: #2F8A6A;"></i>
                            <h3 class="mt-3 mb-0">FinControl</h3>
                            <p class="text-muted">Sistema de Gestão Financeira Pessoal</p>
                        </div>

                        <?php if (isset($erro) || (function_exists('obterFlashErro') && $erro = obterFlashErro())): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <?= $erro ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="<?= $basePath ?? '' ?>/login">
                            <input type="hidden" name="_token" value="<?= $csrf_token ?>">
                            
                            <div class="mb-3">
                                <label for="senha" class="form-label">Senha do Administrador</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                    <input type="password" class="form-control form-control-lg" id="senha" name="senha" placeholder="Digite sua senha" required autofocus>
                                </div>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="bi bi-box-arrow-in-right me-2"></i>Entrar
                                </button>
                            </div>
                        </form>

                        <div class="text-center mt-4">
                            <small class="text-muted">Senha padrão: <code>123456</code></small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>