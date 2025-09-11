<?php
require_once __DIR__ . '/../models/Cliente.php';
class ClienteController {
    private $model;
    public function __construct(){ $this->model = new Cliente(); }

    public function listAjax() {
        $page = isset($_GET['page']) ? max(1,(int)$_GET['page']) : 1;
        $limit = 10;
        $filter = isset($_GET['filter']) ? trim($_GET['filter']) : '';
        $offset = ($page-1)*$limit;
        $data = $this->model->list($offset,$limit,$filter);
        $total = $this->model->count($filter);
        header('Content-Type: application/json');
        echo json_encode(['data'=>$data,'total'=>$total,'page'=>$page,'limit'=>$limit]);
    }

    public function saveAjax() {
        $payload = json_decode(file_get_contents('php://input'), true);
        if(empty($payload['nome']) || empty($payload['cpf']) || empty($payload['email'])) {
            http_response_code(400);
            echo json_encode(['error'=>'Campos obrigatórios']);
            return;
        }
        $id = $this->model->save($payload);
        echo json_encode(['success'=>true,'id'=>$id]);
    }

    public function getAjax() {
        $id = $_GET['id'] ?? null;
        if(!$id) { http_response_code(400); echo json_encode(['error'=>'id ausente']); return; }
        $c = $this->model->find($id);
        header('Content-Type: application/json');
        echo json_encode($c);
    }

    public function deleteAjax() {
        $id = $_POST['id'] ?? null;
        if(!$id) { http_response_code(400); echo json_encode(['error'=>'id ausente']); return; }
        $this->model->softDelete($id);
        echo json_encode(['success'=>true]);
    }
}
