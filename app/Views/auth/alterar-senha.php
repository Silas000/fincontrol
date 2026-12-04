<?php
$rotaAtual = '';
require_once __DIR__ . '/../layouts/app.php';
?>

<?php ob_start(); ?>

<div class="d-flex justify-content-center align-items-center" style="min-height: 70vh;">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-5">
                <div class="text-center mb-4">
                    <i class="bi bi-key" style="font-size: 3rem; color: #2F8A6A;"></i>
                    <h3 class="mt-3 mb-0">Alterar Senha</h3>
                    <p class="text-muted">Digite sua senha atual e a nova senha</p>
                </div>

                <?php if (isset($erro) || (function_exists('obterFlashErro') && $erro = obterFlashErro())): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?= $erro ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <form method="POST" action="<?= $basePath ?? '' ?>/alterar-senha" id="formSenha">
                    <input type="hidden" name="_token" value="<?= $csrf_token ?>">

                    <div class="mb-3">
                        <label for="senha_atual" class="form-label">Senha Atual <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input type="password" class="form-control" id="senha_atual" name="senha_atual" placeholder="Senha atual" required autocomplete="current-password">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="nova_senha" class="form-label">Nova Senha <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                            <input type="password" class="form-control" id="nova_senha" name="nova_senha" placeholder="Nova senha (mín. 6 caracteres)" required minlength="6" autocomplete="new-password">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="confirmar_senha" class="form-label">Confirmar Nova Senha <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                            <input type="password" class="form-control" id="confirmar_senha" name="confirmar_senha" placeholder="Confirme a nova senha" required autocomplete="new-password">
                        </div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-check-lg me-2"></i>Alterar Senha
                        </button>
                    </div>
                </form>

                <div class="text-center mt-4">
                    <a href="<?= $basePath ?? '' ?>/dashboard" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i>Voltar ao Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$conteudo = ob_get_clean();
$scriptsExtra = '
<script>
document.getElementById("formSenha").addEventListener("submit", function(e) {
    const novaSenha = document.getElementById("nova_senha").value;
    const confirmarSenha = document.getElementById("confirmar_senha").value;
    
    if (novaSenha !== confirmarSenha) {
        e.preventDefault();
        Swal.fire({
            icon: "error",
            title: "Erro",
            text: "As senhas não coincidem!"
        });
        return false;
    }
    
    if (novaSenha.length < 6) {
        e.preventDefault();
        Swal.fire({
            icon: "error",
            title: "Erro",
            text: "A nova senha deve ter no mínimo 6 caracteres!"
        });
        return false;
    }
    
    const submitBtn = this.querySelector("button[type=submit]");
    submitBtn.disabled = true;
    submitBtn.innerHTML = "<span class=\"spinner-border spinner-border-sm me-2\"></span>Alterando...";
});
</script>
';
?>