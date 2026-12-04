CREATE DATABASE IF NOT EXISTS fincontrol CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE fincontrol;

CREATE TABLE configuracoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    chave VARCHAR(100) NOT NULL UNIQUE,
    valor TEXT,
    descricao VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE contas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    tipo ENUM('carteira', 'conta_corrente', 'poupanca', 'investimento', 'cartao_credito', 'outro') NOT NULL DEFAULT 'carteira',
    saldo_inicial DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    saldo_atual DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    cor VARCHAR(7) DEFAULT '#0d6efd',
    icone VARCHAR(50) DEFAULT 'bi-wallet',
    ativa TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    tipo ENUM('receita', 'despesa') NOT NULL,
    cor VARCHAR(7) DEFAULT '#0d6efd',
    icone VARCHAR(50) DEFAULT 'bi-tag',
    ativa TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE lancamentos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    descricao VARCHAR(255) NOT NULL,
    valor DECIMAL(15,2) NOT NULL,
    data_lancamento DATE NOT NULL,
    tipo ENUM('receita', 'despesa', 'transferencia') NOT NULL,
    conta_id INT NOT NULL,
    conta_destino_id INT NULL,
    categoria_id INT NULL,
    observacao TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (conta_id) REFERENCES contas(id) ON DELETE RESTRICT,
    FOREIGN KEY (conta_destino_id) REFERENCES contas(id) ON DELETE SET NULL,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON DELETE SET NULL
);

CREATE TABLE metas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    descricao TEXT,
    valor_alvo DECIMAL(15,2) NOT NULL,
    valor_atual DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    data_inicio DATE NOT NULL,
    data_fim DATE NOT NULL,
    cor VARCHAR(7) DEFAULT '#198754',
    icone VARCHAR(50) DEFAULT 'bi-bullseye',
    ativa TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO configuracoes (chave, valor, descricao) VALUES
('senha_admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Senha do administrador (hash: 123456)'),
('nome_sistema', 'FinControl', 'Nome do sistema'),
('moeda', 'BRL', 'Código da moeda'),
('simbolo_moeda', 'R$', 'Símbolo da moeda'),
('formato_data', 'd/m/Y', 'Formato de data para exibição'),
('primeiro_dia_mes', '1', 'Primeiro dia do mês para relatórios (1-28)');

INSERT INTO contas (nome, tipo, saldo_inicial, saldo_atual, cor, icone) VALUES
('Carteira', 'carteira', 0.00, 0.00, '#0d6efd', 'bi-wallet'),
('Nubank', 'conta_corrente', 0.00, 0.00, '#862e9c', 'bi-credit-card'),
('Banco Inter', 'conta_corrente', 0.00, 0.00, '#ff6b00', 'bi-bank'),
('Caixa', 'conta_corrente', 0.00, 0.00, '#0066cc', 'bi-building'),
('Investimentos', 'investimento', 0.00, 0.00, '#198754', 'bi-graph-up');

INSERT INTO categorias (nome, tipo, cor, icone) VALUES
('Salário', 'receita', '#198754', 'bi-cash-stack'),
('Freelance', 'receita', '#0dcaf0', 'bi-laptop'),
('Investimentos', 'receita', '#198754', 'bi-graph-up-arrow'),
('Outras Receitas', 'receita', '#6f42c1', 'bi-plus-circle'),

('Alimentação', 'despesa', '#dc3545', 'bi-egg-fried'),
('Transporte', 'despesa', '#fd7e14', 'bi-bus-front'),
('Moradia', 'despesa', '#6c757d', 'bi-house'),
('Saúde', 'despesa', '#dc3545', 'bi-heart-pulse'),
('Educação', 'despesa', '#0d6efd', 'bi-book'),
('Lazer', 'despesa', '#e83e8c', 'bi-controller'),
('Compras', 'despesa', '#ffc107', 'bi-bag'),
('Outras Despesas', 'despesa', '#6c757d', 'bi-tag');