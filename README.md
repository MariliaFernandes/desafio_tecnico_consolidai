# Desafio Técnico - Sistema Clientes e Pedidos (PHP puro)

## Descrição
Projeto complete para o desafio técnico: CRUD de clientes e pedidos, usando PHP puro (MVC simples), MySQL, Bootstrap e jQuery.
Funcionalidades:
- CRUD de Clientes (soft delete)
- CRUD de Pedidos com múltiplos produtos (tabela pedido_produtos)
- Paginação server-side
- AJAX com jQuery para ações CRUD (sem reload)
- Transações ao salvar pedidos

## Instalação
1. Configure seu servidor (XAMPP / Laragon / LAMP).
2. Aponte o DocumentRoot para `public/` dentro do projeto ou acesse via `http://localhost/desafio_tecnico_consolidai/public/index.php`.
3. Importe o banco de dados:
   - arquivo SQL em `db/desafio_php.sql`
   `mysql -u root desafio_php < db/desafio_php.sql`
   (usuário: root, senha: vazia, banco: desafio_php)
4. Ajuste credenciais, se necessário, em `app/models/Database.php`.

## Executar
Abra no navegador:
`http://localhost/desafio_tecnico_consolidai/public/index.php?r=clientes.list`

## Endpoints importantes (roteador via query string `r`)
- `index.php?r=clientes.list` - Listagem de clientes
- `index.php?r=clientes.form` - Form de cliente (create/edit)
- `index.php?r=pedidos.list` - Listagem de pedidos
- `index.php?r=pedidos.form` - Form de pedido
- AJAX:
  - `index.php?r=ajax.clientes.list`
  - `index.php?r=ajax.clientes.get`
  - `index.php?r=ajax.clientes.save`
  - `index.php?r=ajax.clientes.delete`
  - `index.php?r=ajax.produtos.all`
  - `index.php?r=ajax.pedidos.*`

## Testes manuais
1. Criar/editar/excluir cliente.
2. Criar pedido com múltiplos produtos, verificar total.
3. Paginação e filtros.

## Observações
- O projeto usa PDO, prepared statements e transações.
- data_alteracao é mantida pelo MySQL via TIMESTAMP ON UPDATE.
