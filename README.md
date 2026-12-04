# FinControl

Sistema de gestão financeira pessoal desenvolvido em PHP com arquitetura MVC.

O FinControl é um painel pessoal (uso único do administrador) para controlar contas, lançamentos, categorias, metas e evolução patrimonial.

## Stack

### Backend
- PHP 8.5+
- Composer (PSR-4)
- Arquitetura MVC
- PDO + Prepared Statements
- MySQL 8+

### Frontend
- Bootstrap 5.3
- Bootstrap Icons
- Chart.js
- SweetAlert2
- DataTables

## Funcionalidades

- **Dashboard**: saldo total, receitas/despesas/economia do mês, últimos lançamentos, gráficos e metas.
- **Contas**: cadastro/edição/exclusão, tipos (carteira, conta corrente, poupança, investimento, cartão, outro), saldo inicial/atual.
- **Categorias**: categorias de receita e despesa com cor/ícone.
- **Lançamentos**: receitas, despesas e transferências (com atualização de saldo das contas).
- **Metas financeiras**: valor alvo/atual, prazo, progresso percentual e status.
- **Relatórios**: mensal, anual, por categoria e evolução patrimonial.
- **Autenticação**: senha única do administrador (hash bcrypt), troca de senha, CSRF.

## Capturas de tela

### Login
![Login](https://i.imgur.com/FcSDCPL.png)

### Dashboard
![Dashboard](https://i.imgur.com/004sugn.png)

### Contas
![Contas](https://i.imgur.com/i6Zzp0a.png)

### Lançamentos
![Lançamentos](https://i.imgur.com/d0d1KRK.png)

### Categorias
![Categorias](https://i.imgur.com/DvlCgun.png)

### Metas
![Metas](https://i.imgur.com/V8QeL5S.png)

### Relatórios
![Relatórios](https://i.imgur.com/UCoHkQt.png)

## Estrutura

```text
fincontrol/
├── app/
│   ├── Controllers/
│   ├── Core/            # App, Router, Request, Response, Session, Controller, Model
│   ├── Models/
│   ├── Views/
│   ├── Services/
│   ├── Helpers/
│   └── Middleware/
├── config/              # database.php, routes.php
├── database/            # database.sql, seed.sql
├── public/              # index.php, .htaccess, css/, js/
├── storage/
├── .env
├── composer.json
└── README.md
```

## Requisitos

- PHP 8.5+ (compatível com o código atual)
- MySQL 8+
- Composer
- Apache (XAMPP) ou servidor embutido do PHP

## Instalação

1. Clonar/copiar o projeto para `C:\xampp\htdocs\fincontrol` (ou equivalente).
2. Instalar dependências:
   ```bash
   composer install
   ```
3. Criar o `.env` (baseado no exemplo):
   ```bash
   copy .env.example .env
   ```
4. Ajustar credenciais do banco no `.env`.
5. Criar banco e tabelas:
   ```bash
   mysql -u root -p < database/database.sql
   ```
6. (Opcional) Popular com dados fictícios:
   ```bash
   mysql -u root -p fincontrol < database/seed.sql
   ```

## Execução

### Opção A — Apache/XAMPP (recomendado)
- Garanta `mod_rewrite` ativo e `AllowOverride All` para o `htdocs`.
- Acesse: `http://localhost/fincontrol/public/`
- O `public/.htaccess` já direciona as rotas para `index.php`.

### Opção B — Servidor embutido do PHP
```bash
php -S localhost:8000 -t public
```
Acesse: `http://localhost:8000/`

> O sistema detecta automaticamente o *base path* (funciona em subpasta no Apache e na raiz do servidor embutido).

## Configuração (.env)

```env
APP_NAME=FinControl
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost/fincontrol/public
APP_BASE_PATH=/fincontrol/public

DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=fincontrol
DB_USERNAME=root
DB_PASSWORD=

CURRENCY_SYMBOL=R$
DATE_FORMAT=d/m/Y
```

## Credenciais padrão

- **Senha do administrador:** `123456`
- Altere em: `/alterar-senha`

## Banco de dados

Tabelas principais:
- `configuracoes` (inclui hash da senha do admin)
- `contas`
- `categorias`
- `lancamentos`
- `metas`

O `database/seed.sql` inclui dados fictícios (contas, categorias, lançamentos e metas) para visualização do dashboard/relatórios.

> Observação: o seed usa `INSERT` simples; executá-lo mais de uma vez duplica lançamentos/metas.

## Rotas principais

| Rota | Descrição |
|---|---|
| `/login` | Login |
| `/dashboard` | Dashboard |
| `/contas` | Contas (listar/criar/editar/excluir) |
| `/categorias` | Categorias |
| `/lancamentos` | Lançamentos (receita/despesa/transferência) |
| `/metas` | Metas financeiras |
| `/relatorios` | Relatório mensal |
| `/relatorios/anual` | Relatório anual |
| `/relatorios/categoria` | Por categoria |
| `/relatorios/evolucao` | Evolução patrimonial |

## Verificação rápida (smoke test)

```bash
# sintaxe PHP
Get-ChildItem -Path app,config,public -Recurse -Filter *.php | ForEach-Object { php -l $_.FullName }

# servidor embutido
php -S localhost:8000 -t public
```

Validações manuais recomendadas: login/logout, CRUD de contas/categorias, criar receita/despesa/transferência (confere saldo), atualizar meta, abrir relatórios.

## Segurança

- PDO com prepared statements
- CSRF token nos formulários
- Senha com `password_hash`/`password_verify` (bcrypt)
- Sessão com cookie `HttpOnly` e `SameSite=Lax`
- Validação de dados no backend

## Convenções

- Código em português (métodos, variáveis, classes de domínio)
- MVC + PSR-4 (`App\` -> `app/`)
- Sem tabela de usuários (sistema pessoal de uso único)

## Licença

Uso pessoal.
