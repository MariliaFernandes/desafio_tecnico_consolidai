<?php
require_once __DIR__ . '/../app/controllers/ClienteController.php';
require_once __DIR__ . '/../app/controllers/PedidoController.php';

// Simple router via ?r=...
$r = $_GET['r'] ?? 'clientes.list';

switch($r) {
    case 'clientes.list':
        require __DIR__ . '/../app/views/clientes/list.php';
        break;
    case 'clientes.form':
        require __DIR__ . '/../app/views/clientes/form.php';
        break;
    case 'pedidos.list':
        require __DIR__ . '/../app/views/pedidos/list.php';
        break;
    case 'pedidos.form':
        require __DIR__ . '/../app/views/pedidos/form.php';
        break;
    case 'ajax.clientes.list':
        (new ClienteController())->listAjax(); break;
    case 'ajax.clientes.get':
        (new ClienteController())->getAjax(); break;
    case 'ajax.clientes.save':
        (new ClienteController())->saveAjax(); break;
    case 'ajax.clientes.delete':
        (new ClienteController())->deleteAjax(); break;
    case 'ajax.pedidos.list':
        (new PedidoController())->listAjax(); break;
    case 'ajax.pedidos.get':
        (new PedidoController())->getAjax(); break;
    case 'ajax.pedidos.save':
        (new PedidoController())->saveAjax(); break;
    case 'ajax.pedidos.delete':
        (new PedidoController())->deleteAjax(); break;
    case 'ajax.produtos.all':
        require_once __DIR__ . '/../app/models/Produto.php';
        header('Content-Type: application/json');
        echo json_encode((new Produto())->allActive());
        break;
    case 'ajax.clientes.all':
        require_once __DIR__ . '/../app/models/Cliente.php';
        header('Content-Type: application/json');
        echo json_encode((new Cliente())->list(0,1000,''));
        break;
    default:
        echo 'Rota inválida';
}
