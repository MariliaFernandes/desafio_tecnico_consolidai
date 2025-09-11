<?php
require_once __DIR__ . '/Database.php';
class Produto {
    private $pdo;
    public function __construct(){ $this->pdo = Database::getInstance(); }

    public function allActive() {
        $stmt = $this->pdo->query("SELECT * FROM produtos WHERE status='ativo'");
        return $stmt->fetchAll();
    }

    public function find($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM produtos WHERE id=:id");
        $stmt->execute([':id'=>$id]);
        return $stmt->fetch();
    }
}
