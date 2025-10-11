# 🧩 Desafio Técnico — Desenvolvedor PHP
Pra realização desse teste o candidato deverá realizar um fork do repositório, realizar o teste inserindo os arquivos dentro do mesmo repositório e ao finalizar todo o teste deverá realizar um Pull Request para o repositório original
## 📋 Descrição

Este desafio tem como objetivo avaliar sua capacidade de desenvolver uma aplicação web completa utilizando apenas **PHP (sem frameworks)**, **MySQL**, **Bootstrap**, **jQuery** e **JavaScript**.

Você deverá construir um **sistema de gerenciamento de Clientes e Pedidos** com **operações CRUD completas**, **paginação server-side** e **relacionamento de pedidos com múltiplos produtos**, aplicando boas práticas de código, separação em camadas (MVC), organização e clareza.

---

## 🏗️ O que você irá construir

### 1. 👤 CRUD de Clientes

Crie uma aplicação web simples:

#### 📄 Página 1 — Listagem de Clientes
- Exibir uma **tabela responsiva** com os clientes.
- Implementar **filtro de busca** (por nome, e-mail ou CPF).
- Exibir botões para:
  - **Editar** (leva à página de edição)
  - **Excluir** (soft delete — apenas muda o status para "excluído")
- Não exibir clientes com status "excluído".
- Implementar **paginação server-side** (carregar registros do banco conforme a página atual).
- Usar **AJAX com jQuery** para as ações de CRUD (sem recarregar a página).

#### 📄 Página 2 — Edição de Cliente
- Permitir **criação e edição** de clientes.
- Campos obrigatórios:
  - nome
  - cpf
  - email
  - status (ativo/inativo)
- Registrar a data da última alteração automaticamente (`data_alteracao`).

---

### 2. 📦 CRUD de Pedidos

Cada pedido pertence a um cliente e pode conter **vários produtos**.

#### 📄 Página de Listagem de Pedidos
- Exibir uma tabela de pedidos com:
  - ID do pedido
  - Nome do cliente
  - Valor total (somatório dos produtos)
  - Data do pedido
  - Status (ativo, inativo, excluído)
- Implementar filtro por cliente e status.
- Implementar **paginação server-side**.
- Ações:
  - Editar pedido
  - Excluir (soft delete)
- A página de edição/cadastro deve permitir selecionar múltiplos produtos e suas quantidades.  
  Cada produto adicionado vai para a tabela `pedido_produtos`.

#### 📄 Página de Edição/Cadastro de Pedido
- Selecionar cliente (dropdown carregado do banco via AJAX).  
- Selecionar produtos e quantidade.  
- Registrar `data_alteracao`.  
- O total do pedido é calculado somando (`quantidade * preco_unitario`) de cada produto.

---

#### Produtos padrão (inserts)

```sql
CREATE TABLE produtos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(255) NOT NULL,
  preco DECIMAL(10,2) NOT NULL,
  estoque INT NOT NULL,
  descricao TEXT,
  status ENUM('ativo','inativo','excluido') DEFAULT 'ativo',
  data_alteracao DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO produtos (nome, preco, estoque, descricao, status) VALUES
('Caneta Azul', 2.50, 100, 'Caneta esferográfica azul', 'ativo'),
('Caderno 100 folhas', 12.00, 50, 'Caderno pautado 100 folhas', 'ativo'),
('Mochila Escolar', 89.90, 20, 'Mochila resistente', 'ativo'),
('Lápis HB', 1.20, 200, 'Lápis grafite HB', 'ativo'),
('Borracha Branca', 1.50, 150, 'Borracha macia', 'ativo'),
('Marcador de Texto', 5.00, 60, 'Marcador amarelo fluorescente', 'ativo'),
('Agenda 2025', 25.00, 30, 'Agenda anual 2025', 'ativo'),
('Apontador', 3.00, 100, 'Apontador de metal', 'ativo'),
('Régua 30cm', 4.50, 80, 'Régua plástica 30cm', 'ativo'),
('Calculadora Científica', 120.00, 15, 'Calculadora científica básica', 'ativo');

** Para o teste ser válido, o candidato deverá preencher toda a documentação básica dentro deste mesmo arquivo README.md informando todos os tópicos necessários pra ser executado no ambiente do testador. **
** Em casos de problema de execução do ambiente do avaliador, o teste poderá ser desconsiderado. **

## Instalação

## Utilização

## Funcionamento
