<?php
require_once __DIR__ . '/Database.php';
class Cliente {
    private $pdo;
    public function __construct(){ $this->pdo = Database::getInstance(); }

    public function count($filter = '') {
        $sql = "SELECT COUNT(*) FROM clientes WHERE status <> 'excluido' ";
        $params = [];
        if ($filter !== '') {
            $sql .= "AND (nome LIKE :f OR email LIKE :f OR cpf LIKE :f)";
            $params[':f'] = "%$filter%";
        }
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    public function list($offset, $limit, $filter = '') {
        $sql = "SELECT * FROM clientes WHERE status <> 'excluido' ";
        $params = [];
        if ($filter !== '') {
            $sql .= "AND (nome LIKE :f OR email LIKE :f OR cpf LIKE :f) ";
            $params[':f'] = "%$filter%";
        }
        $sql .= "ORDER BY id DESC LIMIT :offset, :limit";
        $stmt = $this->pdo->prepare($sql);
        foreach ($params as $k=>$v) $stmt->bindValue($k,$v);
        $stmt->bindValue(':offset',(int)$offset,PDO::PARAM_INT);
        $stmt->bindValue(':limit',(int)$limit,PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function find($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM clientes WHERE id=:id");
        $stmt->execute([':id'=>$id]);
        return $stmt->fetch();
    }

    public function save($data) {
        if (!empty($data['id'])) {
            $stmt = $this->pdo->prepare("UPDATE clientes SET nome=:nome, cpf=:cpf, email=:email, status=:status WHERE id=:id");
            $stmt->execute([
                ':nome'=>$data['nome'], ':cpf'=>$data['cpf'], ':email'=>$data['email'],
                ':status'=>$data['status'], ':id'=>$data['id']
            ]);
            return $data['id'];
        } else {
            $stmt = $this->pdo->prepare("INSERT INTO clientes (nome,cpf,email,status) VALUES (:nome,:cpf,:email,:status)");
            $stmt->execute([
                ':nome'=>$data['nome'], ':cpf'=>$data['cpf'], ':email'=>$data['email'],
                ':status'=>$data['status']
            ]);
            return $this->pdo->lastInsertId();
        }
    }

    public function softDelete($id) {
        $stmt = $this->pdo->prepare("UPDATE clientes SET status='excluido' WHERE id=:id");
        return $stmt->execute([':id'=>$id]);
    }
}
