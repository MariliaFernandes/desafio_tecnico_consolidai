<?php
require_once __DIR__ . '/../models/Pedido.php';
require_once __DIR__ . '/../models/Cliente.php';
require_once __DIR__ . '/../models/Produto.php';

class PedidoController {
    private $model;
    public function __construct(){ $this->model = new Pedido(); }

    public function listAjax() {
        $page = isset($_GET['page']) ? max(1,(int)$_GET['page']) : 1;
        $limit = 10;
        $cliente = $_GET['cliente'] ?? null;
        $status = $_GET['status'] ?? null;
        $offset = ($page-1)*$limit;
        $data = $this->model->list($offset,$limit,$cliente,$status);
        $total = $this->model->count($cliente,$status);
        header('Content-Type: application/json');
        echo json_encode(['data'=>$data,'total'=>$total,'page'=>$page,'limit'=>$limit]);
    }

    public function getAjax() {
        $id = $_GET['id'] ?? null;
        if(!$id) { http_response_code(400); echo json_encode(['error'=>'id ausente']); return; }
        $p = $this->model->find($id);
        header('Content-Type: application/json');
        echo json_encode($p);
    }

    public function saveAjax() {
        $payload = json_decode(file_get_contents('php://input'), true);
        if(empty($payload['cliente_id']) || empty($payload['produtos'])) {
            http_response_code(400);
            echo json_encode(['error'=>'Campos obrigatórios']);
            return;
        }
        $id = $this->model->save($payload);
        echo json_encode(['success'=>true,'id'=>$id]);
    }

    public function deleteAjax() {
        $id = $_POST['id'] ?? null;
        if(!$id) { http_response_code(400); echo json_encode(['error'=>'id ausente']); return; }
        $this->model->softDelete($id);
        echo json_encode(['success'=>true]);
    }
}
