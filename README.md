# FinControl

Sistema de Gestão Financeira Pessoal desenvolvido em PHP com arquitetura MVC.

## Características

- **Dashboard** financeiro com visão geral
- **Contas** - Gerenciamento de carteiras, bancos, investimentos
- **Categorias** - Classificação de receitas e despesas
- **Lançamentos** - Receitas, despesas e transferências
- **Metas Financeiras** - Acompanhamento de objetivos
- **Relatórios** - Mensal, anual, por categoria e evolução patrimonial
- **Autenticação** - Sistema de login com senha única

## Stack Tecnológica

### Backend
- PHP 8.5+
- Composer (PSR-4 Autoload)
- Arquitetura MVC
- PDO com Prepared Statements
- MySQL 8+

### Frontend
- Bootstrap 5.3+
- Bootstrap Icons
- Chart.js
- SweetAlert2
- DataTables

## Estrutura do Projeto

```
fincontrol/
├── app/
│   ├── Controllers/
│   ├── Models/
│   ├── Views/
│   ├── Core/
│   ├── Services/
│   ├── Helpers/
│   └── Middleware/
├── config/
├── public/
├── storage/
├── vendor/
├── database/
├── .env
├── composer.json
└── README.md
```

## Instalação

1. Clone o repositório
2. Execute `composer install`
3. Configure o arquivo `.env` com suas credenciais do banco
4. Crie o banco de dados executando `database/database.sql`
5. (Opcional) Execute `database/seed.sql` para dados de exemplo
6. Configure o Apache/Nginx para apontar para a pasta `public/`
7. Acesse `http://localhost/fincontrol/public`

## Configuração do Banco de Dados

Edite o arquivo `.env`:

```env
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=fincontrol
DB_USERNAME=root
DB_PASSWORD=
```

## Credenciais Padrão

- **Senha**: `123456`
- Altere a senha no primeiro acesso em `/alterar-senha`

## Funcionalidades

### Dashboard
- Saldo total consolidado
- Receitas, despesas e economia do mês
- Últimos lançamentos
- Gráficos de gastos por categoria
- Metas financeiras com progresso
- Evolução patrimonial (12 meses)

### Contas
- Cadastro de múltiplas contas (carteira, conta corrente, poupança, investimento, cartão de crédito)
- Saldo inicial e atual
- Cores e ícones personalizáveis
- Ativação/desativação

### Categorias
- Categorias de receita e despesa
- Cores e ícones personalizáveis
- Ativação/desativação

### Lançamentos
- Receitas, despesas e transferências
- Vinculação a conta e categoria
- Observações
- Filtros por período, tipo, conta e categoria

### Metas Financeiras
- Criação de metas com valor alvo e prazo
- Acompanhamento de progresso em tempo real
- Status: em andamento, concluída, vencida
- Progresso geral consolidado

### Relatórios
- **Mensal**: Resumo do mês, gráficos por categoria, evolução patrimonial
- **Anual**: Comparativo mês a mês, top categorias
- **Por Categoria**: Detalhamento com percentuais
- **Evolução Patrimonial**: Gráfico de linha com receitas, despesas e saldo

## Rotas Principais

| Rota | Descrição |
|------|-----------|
| `/login` | Página de login |
| `/dashboard` | Dashboard principal |
| `/contas` | Lista de contas |
| `/contas/criar` | Nova conta |
| `/lancamentos` | Lista de lançamentos |
| `/lancamentos/criar` | Novo lançamento |
| `/categorias` | Lista de categorias |
| `/metas` | Metas financeiras |
| `/relatorios` | Relatório mensal |
| `/relatorios/anual` | Relatório anual |
| `/relatorios/categoria` | Por categoria |
| `/relatorios/evolucao` | Evolução patrimonial |

## Segurança

- Prepared Statements (PDO) - Prevenção de SQL Injection
- CSRF Token em todos os formulários
- Hash de senha com bcrypt
- Validação de dados no backend
- Sessões seguras

## Convenções de Código

- Código em **português** (nomes de funções, variáveis, classes)
- Padrão **MVC** rigoroso
- **PSR-4** para autoload
- **SOLID** quando aplicável
- Commits seguindo **Conventional Commits**

## Licença

Este projeto é de uso pessoal.