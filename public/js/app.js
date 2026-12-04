// FinControl - JavaScript Personalizado

document.addEventListener('DOMContentLoaded', function() {
    // Inicializar tooltips
    inicializarTooltips();
    
    // Inicializar sidebar toggle
    inicializarSidebarToggle();
    
    // Inicializar confirmações de exclusão
    inicializarConfirmacoes();
    
    // Formatação de moeda
    inicializarFormatacaoMoeda();
    
    // Auto-hide alerts
    autoHideAlerts();
});

/**
 * Inicializa tooltips do Bootstrap
 */
function inicializarTooltips() {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
}

/**
 * Inicializa toggle do sidebar
 */
function inicializarSidebarToggle() {
    const menuToggle = document.getElementById('menu-toggle');
    const wrapper = document.getElementById('wrapper');
    
    if (menuToggle && wrapper) {
        menuToggle.addEventListener('click', function() {
            wrapper.classList.toggle('active');
        });
        
        // Fechar sidebar ao clicar fora em mobile
        document.addEventListener('click', function(e) {
            if (window.innerWidth <= 768) {
                const sidebar = document.getElementById('sidebar-wrapper');
                if (sidebar && !sidebar.contains(e.target) && !menuToggle.contains(e.target)) {
                    wrapper.classList.remove('active');
                }
            }
        });
    }
}

/**
 * Inicializa confirmações de exclusão
 */
function inicializarConfirmacoes() {
    window.confirmarExclusao = function(url, mensagem) {
        Swal.fire({
            title: 'Confirmar exclusão',
            text: mensagem || 'Tem certeza que deseja excluir este item?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Sim, excluir',
            cancelButtonText: 'Cancelar',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = url;
            }
        });
    };
}

/**
 * Formatação de moeda em inputs
 */
function inicializarFormatacaoMoeda() {
    document.querySelectorAll('input[data-moeda]').forEach(input => {
        input.addEventListener('blur', function() {
            const valor = parseFloat(this.value);
            if (!isNaN(valor)) {
                this.value = valor.toFixed(2);
            }
        });
    });
}

/**
 * Auto-hide alerts após 5 segundos
 */
function autoHideAlerts() {
    document.querySelectorAll('.alert:not(.alert-permanent)').forEach(alert => {
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });
}

/**
 * Formata número para moeda brasileira
 */
function formatarMoeda(valor, simbolo = 'R$') {
    return simbolo + ' ' + Number(valor).toLocaleString('pt-BR', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });
}

/**
 * Parse moeda brasileira para float
 */
function parseMoeda(valor) {
    return parseFloat(valor.replace(/[^\d,-]/g, '').replace(',', '.')) || 0;
}

/**
 * Mostra loading em botão
 */
function mostrarLoadingBotao(botao, texto = 'Carregando...') {
    botao.disabled = true;
    botao.dataset.originalText = botao.innerHTML;
    botao.innerHTML = `<span class="spinner-border spinner-border-sm me-2" role="status"></span>${texto}`;
}

/**
 * Esconde loading em botão
 */
function esconderLoadingBotao(botao) {
    botao.disabled = false;
    if (botao.dataset.originalText) {
        botao.innerHTML = botao.dataset.originalText;
        delete botao.dataset.originalText;
    }
}

/**
 * Toast de notificação
 */
function mostrarToast(mensagem, tipo = 'success') {
    const toastContainer = document.getElementById('toast-container') || criarToastContainer();
    
    const toastId = 'toast-' + Date.now();
    const icones = {
        success: 'bi-check-circle-fill text-success',
        error: 'bi-x-circle-fill text-danger',
        warning: 'bi-exclamation-triangle-fill text-warning',
        info: 'bi-info-circle-fill text-info'
    };
    
    const toastHtml = `
        <div id="${toastId}" class="toast align-items-center text-white bg-${tipo} border-0" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body d-flex align-items-center">
                    <i class="bi ${icones[tipo]} me-2"></i>
                    ${mensagem}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    `;
    
    toastContainer.insertAdjacentHTML('beforeend', toastHtml);
    const toastEl = document.getElementById(toastId);
    const toast = new bootstrap.Toast(toastEl, { delay: 3000 });
    toast.show();
    
    toastEl.addEventListener('hidden.bs.toast', () => toastEl.remove());
}

function criarToastContainer() {
    const container = document.createElement('div');
    container.id = 'toast-container';
    container.className = 'toast-container position-fixed bottom-0 end-0 p-3';
    container.style.zIndex = '9999';
    document.body.appendChild(container);
    return container;
}

/**
 * Confirmação com SweetAlert2
 */
function confirmarAcao(titulo, texto, callbackConfirmar, callbackCancelar = null) {
    Swal.fire({
        title: titulo,
        text: texto,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#0d6efd',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Confirmar',
        cancelButtonText: 'Cancelar',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed && callbackConfirmar) {
            callbackConfirmar();
        } else if (result.dismiss === Swal.DismissReason.cancel && callbackCancelar) {
            callbackCancelar();
        }
    });
}

/**
 * Alerta de sucesso
 */
function alertaSucesso(titulo, texto) {
    return Swal.fire({
        title: titulo,
        text: texto,
        icon: 'success',
        confirmButtonColor: '#198754',
        confirmButtonText: 'OK'
    });
}

/**
 * Alerta de erro
 */
function alertaErro(titulo, texto) {
    return Swal.fire({
        title: titulo,
        text: texto,
        icon: 'error',
        confirmButtonColor: '#dc3545',
        confirmButtonText: 'OK'
    });
}

/**
 * Debounce function
 */
function debounce(func, wait) {
    let timeout;
    return function(...args) {
        clearTimeout(timeout);
        timeout = setTimeout(() => func.apply(this, args), wait);
    };
}

/**
 * Throttle function
 */
function throttle(func, limit) {
    let inThrottle;
    return function(...args) {
        if (!inThrottle) {
            func.apply(this, args);
            inThrottle = true;
            setTimeout(() => inThrottle = false, limit);
        }
    };
}

/**
 * Copiar texto para clipboard
 */
async function copiarParaClipboard(texto) {
    try {
        await navigator.clipboard.writeText(texto);
        mostrarToast('Copiado para a área de transferência!', 'success');
        return true;
    } catch (err) {
        mostrarToast('Erro ao copiar', 'error');
        return false;
    }
}

/**
 * Download de arquivo
 */
function baixarArquivo(url, nome) {
    const link = document.createElement('a');
    link.href = url;
    link.download = nome;
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

/**
 * Validação de formulário
 */
function validarFormulario(form) {
    let valido = true;
    const inputs = form.querySelectorAll('[required]');
    
    inputs.forEach(input => {
        if (!input.value.trim()) {
            input.classList.add('is-invalid');
            valido = false;
        } else {
            input.classList.remove('is-invalid');
        }
    });
    
    return valido;
}

/**
 * Limpar validação de formulário
 */
function limparValidacaoFormulario(form) {
    form.querySelectorAll('.is-invalid, .is-valid').forEach(el => {
        el.classList.remove('is-invalid', 'is-valid');
    });
}

/**
 * Serializar formulário para objeto
 */
function serializarFormulario(form) {
    const formData = new FormData(form);
    const objeto = {};
    
    for (const [chave, valor] of formData.entries()) {
        if (objeto[chave]) {
            if (!Array.isArray(objeto[chave])) {
                objeto[chave] = [objeto[chave]];
            }
            objeto[chave].push(valor);
        } else {
            objeto[chave] = valor;
        }
    }
    
    return objeto;
}

// Exportar funções globais
window.FinControl = {
    formatarMoeda,
    parseMoeda,
    mostrarLoadingBotao,
    esconderLoadingBotao,
    mostrarToast,
    confirmarAcao,
    alertaSucesso,
    alertaErro,
    debounce,
    throttle,
    copiarParaClipboard,
    baixarArquivo,
    validarFormulario,
    limparValidacaoFormulario,
    serializarFormulario
};