# vitrinedigitalatualizada
#  Sabores da Marta — Vitrine Digital & Painel Administrativo

Aplicação web full-stack desenvolvida para a confeitaria artesanal **Sabores da Marta**, evoluindo um catálogo estático para um sistema dinâmico com persistência de dados, gestão de estoque e painel administrativo protegido.

---

##  Sobre o Projeto

O sistema permite que clientes naveguem pelo cardápio atualizado em tempo real, calculem a quantidade ideal de doces e salgados para festas e enviem pré-encomendas diretamente pelo WhatsApp (com registro automático no banco de dados). 

Para a empreendedora, oferece um **Painel Administrativo** seguro para gerenciar produtos, preços, estoque diário, fotos e consultar o histórico de encomendas.

---

##  Funcionalidades

### Vitrine Pública (`/public/index.php`)
* **Carregamento Dinâmico:** Exibe apenas produtos marcados como ativos (`disponivel = 1`) e com estoque positivo (`estoque > 0`).
* **Filtros por Categoria:** Navegação rápida entre *Todos*, *Doces Artesanais*, *Salgados* e *Kits Festa*.
* **Calculadora de Festa:** Estima automaticamente a quantidade de salgados (10/pessoa) e doces (5/pessoa) conforme o número de convidados e adiciona a sugestão à sacola.
* **Pré-Encomenda Integrada:** Registra o pedido no banco de dados, abate automaticamente as unidades do estoque diário e gera a mensagem formatada para o WhatsApp.
* **Tema Claro & Escuro:** Alternância de tema com persistência via `localStorage`.

### Painel Administrativo (`/public/login.php` & `/public/admin.php`)
* **Autenticação Segura:** Login restrito com verificação de hash (`password_verify`) e controle de sessão PHP.
* **CRUD Completo de Produtos:** Cadastro, edição, ativação/desativação rápida e exclusão com confirmação.
* **Upload de Imagens:** Envio de fotos (`.jpg`, `.jpeg`, `.png`, `.webp`) diretamente pelo painel ou via URL/caminho.
* **Controle de Estoque Diário:** Definição de quantidade disponível por produto com baixa automática a cada encomenda.
* **Filtro por Status:** Visualização segmentada entre *Todos*, *Disponíveis* e *Indisponíveis / Esgotados*.
* **Histórico de Encomendas:** Consulta de todos os pedidos registrados com data/hora, cliente, itens, observações e valor total.

---

##  Tecnologias Utilizadas

* **Back-end:** PHP 8+ (PDO com *Prepared Statements* para prevenção contra SQL Injection)
* **Banco de Dados:** MySQL / MariaDB
* **Front-end:** HTML5, CSS3 (Variáveis CSS / Tema Claro e Escuro), JavaScript (ES6+ / Fetch API) e Bootstrap 5

---

## Estrutura de Pastas

```text
sabores_marta/
├── .env.example              # Modelo de variáveis de ambiente
├── README.md                 # Documentação do projeto
├── database/
│   └── banco.sql             # Script de criação do banco, tabelas e dados iniciais
├── api/
│   ├── conexao.php           # Conexão PDO com o MySQL e inicialização de sessão
│   └── salvar_pedido.php     # Endpoint JSON para gravar encomendas e abater estoque
└── public/
    ├── index.php             # Vitrine pública dinâmica
    ├── login.php             # Tela de autenticação administrativa
    ├── admin.php             # Painel de gerenciamento (CRUD e pedidos)
    ├── style.css             # Estilização personalizada e temas
    ├── script.js             # Lógica do carrinho, calculadora, filtros e WhatsApp
    └── imagens/              # Diretório de imagens dos produtos

# Credenciais de Acesso ao Painel
E-mail: marta@sabores.com
Senha: 123456
