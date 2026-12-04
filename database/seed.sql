USE fincontrol;

-- A senha padrão é: 123456
-- O hash já está inserido na tabela configuracoes via database.sql

-- Dados de exemplo para demonstração (opcional)
-- INSERT INTO lancamentos (descricao, valor, data_lancamento, tipo, conta_id, categoria_id) VALUES
-- ('Salário Janeiro', 5000.00, '2025-01-05', 'receita', 2, 1),
-- ('Supermercado', 350.00, '2025-01-10', 'despesa', 1, 5),
-- ('Transporte público', 150.00, '2025-01-12', 'despesa', 1, 6);

-- INSERT INTO metas (nome, descricao, valor_alvo, valor_atual, data_inicio, data_fim, cor, icone) VALUES
-- ('Reserva de Emergência', 'Reserva para 6 meses de despesas', 15000.00, 5000.00, '2025-01-01', '2025-12-31', '#198754', 'bi-shield-check');