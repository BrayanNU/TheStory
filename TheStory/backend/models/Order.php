<?php
class Order {
    private $conn;
    private $table = "ordenes";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Crear pedido
    public function create($user_id, $data) {
        try {
            $this->conn->beginTransaction();

            // Insertar orden
            $query = "INSERT INTO " . $this->table . " (user_id, total) VALUES (:user_id, :total)";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":user_id", $user_id);
            $stmt->bindParam(":total", $data['total']);
            $stmt->execute();
            $order_id = $this->conn->lastInsertId();

            // Insertar items
            foreach ($data['items'] as $item) {
                $query = "INSERT INTO orden_items (order_id, product_id, quantity, price) 
                          VALUES (:order_id, :product_id, :quantity, :price)";
                $stmt = $this->conn->prepare($query);
                $stmt->bindParam(":order_id", $order_id);
                $stmt->bindParam(":product_id", $item['product_id']);
                $stmt->bindParam(":quantity", $item['quantity']);
                $stmt->bindParam(":price", $item['price']);
                $stmt->execute();
            }

            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollBack();
            return false;
        }
    }

    // Obtener todas las órdenes (admin)
    public function getAll() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Obtener órdenes de un cliente
    public function getByUser($user_id) {
        $query = "SELECT * FROM " . $this->table . " WHERE user_id=:user_id ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Actualizar estado de orden
    public function updateStatus($id, $status) {
        $query = "UPDATE " . $this->table . " SET status=:status WHERE id=:id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->bindParam(":status", $status);
        return $stmt->execute();
    }
}
?>
