USE fincontrol;

INSERT INTO users (
    nome,
    email,
    senha
)
VALUES (
    'Administrador',
    'admin@fincontrol.com',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'
);
-- senha: 123456

INSERT INTO categories (user_id, nome, tipo)
VALUES
(1, 'Salário', 'receita'),
(1, 'Freelance', 'receita'),
(1, 'Investimentos', 'receita'),

(1, 'Alimentação', 'despesa'),
(1, 'Transporte', 'despesa'),
(1, 'Moradia', 'despesa'),
(1, 'Saúde', 'despesa'),
(1, 'Educação', 'despesa'),
(1, 'Lazer', 'despesa');