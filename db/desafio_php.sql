CREATE DATABASE IF NOT EXISTS desafio_php DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE desafio_php;

CREATE TABLE IF NOT EXISTS clientes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(255) NOT NULL,
  cpf VARCHAR(14) NOT NULL,
  email VARCHAR(255) NOT NULL,
  status ENUM('ativo','inativo','excluido') DEFAULT 'ativo',
  data_alteracao DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS produtos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(255) NOT NULL,
  preco DECIMAL(10,2) NOT NULL,
  estoque INT NOT NULL,
  descricao TEXT,
  status ENUM('ativo','inativo','excluido') DEFAULT 'ativo',
  data_alteracao DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS pedidos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  cliente_id INT NOT NULL,
  data_pedido DATETIME DEFAULT CURRENT_TIMESTAMP,
  status ENUM('ativo','inativo','excluido') DEFAULT 'ativo',
  data_alteracao DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (cliente_id) REFERENCES clientes(id)
);

CREATE TABLE IF NOT EXISTS pedido_produtos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  pedido_id INT NOT NULL,
  produto_id INT NOT NULL,
  quantidade INT NOT NULL,
  preco_unitario DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (pedido_id) REFERENCES pedidos(id),
  FOREIGN KEY (produto_id) REFERENCES produtos(id)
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
