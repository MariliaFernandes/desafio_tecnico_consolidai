<?php
require_once __DIR__ . '/Database.php';
class Pedido {
    private $pdo;
    public function __construct(){ $this->pdo = Database::getInstance(); }

    public function count($filterCliente = null, $filterStatus = null) {
        $sql = "SELECT COUNT(*) FROM pedidos p JOIN clientes c ON p.cliente_id=c.id WHERE p.status <> 'excluido' ";
        $params=[];
        if($filterCliente) { $sql .= "AND p.cliente_id = :cid "; $params[':cid']=$filterCliente; }
        if($filterStatus) { $sql .= "AND p.status = :st "; $params[':st']=$filterStatus; }
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    public function list($offset,$limit,$filterCliente=null,$filterStatus=null) {
        $sql = "SELECT p.*, c.nome as cliente_nome,
                 (SELECT SUM(pp.quantidade * pp.preco_unitario) FROM pedido_produtos pp WHERE pp.pedido_id = p.id) as total
                 FROM pedidos p JOIN clientes c ON p.cliente_id=c.id
                 WHERE p.status <> 'excluido' ";
        $params = [];
        if($filterCliente) { $sql .= "AND p.cliente_id = :cid "; $params[':cid']=$filterCliente; }
        if($filterStatus) { $sql .= "AND p.status = :st "; $params[':st']=$filterStatus; }
        $sql .= " ORDER BY p.id DESC LIMIT :offset, :limit";
        $stmt = $this->pdo->prepare($sql);
        foreach ($params as $k=>$v) $stmt->bindValue($k,$v);
        $stmt->bindValue(':offset',(int)$offset,PDO::PARAM_INT);
        $stmt->bindValue(':limit',(int)$limit,PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function find($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM pedidos WHERE id=:id");
        $stmt->execute([':id'=>$id]);
        $pedido = $stmt->fetch();
        if($pedido) {
            $stmt = $this->pdo->prepare("SELECT pp.*, pr.nome, pr.preco as preco_unitario FROM pedido_produtos pp JOIN produtos pr ON pp.produto_id=pr.id WHERE pp.pedido_id=:id");
            $stmt->execute([':id'=>$id]);
            $pedido['produtos'] = $stmt->fetchAll();
        }
        return $pedido;
    }

    public function save($data) {
        $this->pdo->beginTransaction();
        try {
            if(!empty($data['id'])) {
                $stmt = $this->pdo->prepare("UPDATE pedidos SET cliente_id=:cid, status=:st WHERE id=:id");
                $stmt->execute([':cid'=>$data['cliente_id'],':st'=>$data['status'],':id'=>$data['id']]);
                $pedido_id = $data['id'];
                $this->pdo->prepare("DELETE FROM pedido_produtos WHERE pedido_id=:id")->execute([':id'=>$pedido_id]);
            } else {
                $stmt = $this->pdo->prepare("INSERT INTO pedidos (cliente_id,status) VALUES (:cid,:st)");
                $stmt->execute([':cid'=>$data['cliente_id'],':st'=>$data['status']]);
                $pedido_id = $this->pdo->lastInsertId();
            }
            $stmtInsert = $this->pdo->prepare("INSERT INTO pedido_produtos (pedido_id,produto_id,quantidade,preco_unitario) VALUES (:pid,:prid,:qtd,:preco)");
            foreach($data['produtos'] as $p) {
                $stmtInsert->execute([
                    ':pid'=>$pedido_id,
                    ':prid'=>$p['produto_id'],
                    ':qtd'=>$p['quantidade'],
                    ':preco'=>$p['preco_unitario']
                ]);
            }
            $this->pdo->commit();
            return $pedido_id;
        } catch (Exception $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    public function softDelete($id) {
        $stmt = $this->pdo->prepare("UPDATE pedidos SET status='excluido' WHERE id=:id");
        return $stmt->execute([':id'=>$id]);
    }
}
