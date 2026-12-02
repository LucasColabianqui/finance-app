# 📈 Finance App – Simulador de Investimentos na B3

Aplicação web em **Laravel 12** para simular investimentos em ações da bolsa brasileira. Cada usuário começa com **R$ 5.000,00** fictícios, consulta cotações em tempo real pela [brapi.dev](https://brapi.dev), compra e vende ações e acompanha a carteira e o histórico de operações.

Projeto desenvolvido em grupo na disciplina de Programação Web do Instituto Federal Fluminense (IFF).

---

## 📸 Telas

| Início | Cadastro |
|---|---|
| ![Página inicial](docs/screenshots/01-inicio.png) | ![Cadastro](docs/screenshots/02-cadastro.png) |
| **Dashboard** | **Consulta de cotação** |
| ![Dashboard](docs/screenshots/03-dashboard.png) | ![Consulta de cotação](docs/screenshots/04-consulta.png) |
| **Compra de ações** | **Carteira** |
| ![Compra de ações](docs/screenshots/05-compra.png) | ![Carteira](docs/screenshots/06-carteira.png) |

![Histórico de transações](docs/screenshots/07-historico.png)

## ✨ Funcionalidades

- **Cadastro e login** com autenticação do Laravel; rotas da área logada protegidas por middleware
- **Consulta de cotação** de qualquer ação da B3 pela API da brapi.dev
- **Compra e venda** pelo preço atual de mercado, com validação de saldo e de quantidade em carteira
- **Operações atômicas**: saldo, carteira e histórico são atualizados juntos dentro de uma transação de banco (`DB::transaction`)
- **Carteira** com valor de cada posição, valor em caixa e patrimônio total
- **Histórico** de todas as compras e vendas com data, preço e total

## 🏗️ Estrutura

```
app/
├── Http/Controllers/
│   ├── AuthController.php       # cadastro, login e logout
│   ├── DashboardController.php  # resumo do usuário
│   └── StockController.php      # consulta, compra, venda, carteira e histórico
├── Models/
│   ├── User.php                 # usuário com saldo em caixa (cash)
│   ├── Portfolio.php            # ações que o usuário possui
│   └── Transaction.php          # registro de cada operação
└── Services/
    └── StockService.php         # integração com a API da brapi.dev (Guzzle)
resources/views/                 # telas em Blade + Bootstrap 5
database/migrations/             # usuários, carteira e transações
```

## ▶️ Como rodar

Requer PHP 8.2+ e Composer.

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
php artisan serve
```

Acesse `http://localhost:8000`, crie uma conta e comece a investir.

## 🛠️ Tecnologias

PHP 8.2 · Laravel 12 · Blade · Bootstrap 5 · SQLite / MySQL · Guzzle · API brapi.dev

## 👥 Equipe

- Lucas Colabianqui
- Paulo Fernando
- William
