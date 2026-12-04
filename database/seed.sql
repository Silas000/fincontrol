USE fincontrol;

-- Senha do administrador: 123456
-- (hash já definido em database.sql na tabela configuracoes)

-- Ajusta saldos iniciais das contas (para refletir os lançamentos de exemplo)
UPDATE contas SET saldo_inicial = 500.00,  saldo_atual = 2450.00  WHERE nome = 'Carteira';
UPDATE contas SET saldo_inicial = 2500.00, saldo_atual = 6120.00  WHERE nome = 'Nubank';
UPDATE contas SET saldo_inicial = 1200.00, saldo_atual = 3380.50  WHERE nome = 'Banco Inter';
UPDATE contas SET saldo_inicial = 800.00,  saldo_atual = 950.00   WHERE nome = 'Caixa';
UPDATE contas SET saldo_inicial = 5000.00, saldo_atual = 8750.00  WHERE nome = 'Investimentos';

-- Lançamentos de exemplo (últimos meses)
-- Receitas
INSERT INTO lancamentos (descricao, valor, data_lancamento, tipo, conta_id, conta_destino_id, categoria_id, observacao) VALUES
('Salário Novembro',        5200.00, '2026-11-05', 'receita', 2, NULL, 1, 'Salário mensal'),
('Freelance site',          1800.00, '2026-11-12', 'receita', 2, NULL, 2, 'Projeto landing page'),
('Rendimento investimentos',  320.00, '2026-11-30', 'receita', 5, NULL, 3, 'Rendimento do mês'),
('Salário Dezembro',        5200.00, '2026-12-05', 'receita', 2, NULL, 1, 'Salário mensal'),
('Freelance manutenção',     950.00, '2026-12-10', 'receita', 2, NULL, 2, 'Manutenção sistema cliente'),
('Venda item usado',         250.00, '2026-12-11', 'receita', 1, NULL, 4, 'Venda de teclado'),
('Rendimento investimentos',  350.00, '2026-12-01', 'receita', 5, NULL, 3, 'Rendimento do mês'),

-- Despesas Novembro
('Supermercado',             680.50, '2026-11-03', 'despesa', 1, NULL, 5, 'Compras do mês'),
('Aluguel',                 1500.00, '2026-11-05', 'despesa', 2, NULL, 7, 'Aluguel apartamento'),
('Conta de luz',             185.30, '2026-11-08', 'despesa', 2, NULL, 7, NULL),
('Internet',                 119.90, '2026-11-10', 'despesa', 2, NULL, 7, 'Fibra 500mb'),
('Uber/Transporte',          145.00, '2026-11-14', 'despesa', 1, NULL, 6, NULL),
('Farmácia',                  89.90, '2026-11-16', 'despesa', 1, NULL, 8, 'Medicamentos'),
('Streaming',                 55.90, '2026-11-18', 'despesa', 3, NULL, 10, 'Netflix + Spotify'),
('Restaurante',              120.00, '2026-11-22', 'despesa', 3, NULL, 5, 'Jantar fim de semana'),
('Curso online',             199.00, '2026-11-25', 'despesa', 2, NULL, 9, 'Curso de PHP'),

-- Despesas Dezembro
('Supermercado',             720.00, '2026-12-02', 'despesa', 1, NULL, 5, 'Compras do mês'),
('Aluguel',                 1500.00, '2026-12-05', 'despesa', 2, NULL, 7, 'Aluguel apartamento'),
('Conta de luz',             210.40, '2026-12-08', 'despesa', 2, NULL, 7, NULL),
('Internet',                 119.90, '2026-12-10', 'despesa', 2, NULL, 7, 'Fibra 500mb'),
('Combustível',              230.00, '2026-12-09', 'despesa', 4, NULL, 6, 'Gasolina'),
('Academia',                 129.90, '2026-12-03', 'despesa', 3, NULL, 8, 'Mensalidade'),
('Cinema',                    78.00, '2026-12-07', 'despesa', 1, NULL, 10, 'Ingressos'),
('Farmácia',                  64.50, '2026-12-11', 'despesa', 1, NULL, 8, NULL),
('Padaria',                   45.80, '2026-12-12', 'despesa', 1, NULL, 5, 'Café da manhã'),

-- Transferências
('Aporte investimentos',     500.00, '2026-11-15', 'transferencia', 2, 5, NULL, 'Aporte mensal'),
('Aporte investimentos',     500.00, '2026-12-06', 'transferencia', 2, 5, NULL, 'Aporte mensal'),
('Reserva para carteira',     300.00, '2026-12-10', 'transferencia', 2, 1, NULL, 'Dinheiro para despesas');

-- Metas financeiras de exemplo
INSERT INTO metas (nome, descricao, valor_alvo, valor_atual, data_inicio, data_fim, cor, icone, ativa) VALUES
('Reserva de Emergência', 'Guardar 6 meses de despesas essenciais', 15000.00, 8750.00, '2026-01-01', '2026-12-31', '#198754', 'bi-shield-check', 1),
('Viagem de Férias',      'Economizar para viagem em janeiro',     5000.00, 2450.00, '2026-06-01', '2026-12-20', '#0d6efd', 'bi-airplane', 1),
('Notebook Novo',         'Trocar notebook de trabalho',           6500.00, 1800.00, '2026-03-01', '2027-03-01', '#6f42c1', 'bi-laptop', 1),
('Quitar Cartão',         'Pagar fatura pendente',                 1200.00, 1200.00, '2026-10-01', '2026-11-30', '#dc3545', 'bi-credit-card', 1);
