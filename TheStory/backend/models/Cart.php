<?php
class Cart {
    private $conn;
    private $tableCarts = "carts";
    private $tableItems = "cart_items";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Crear o buscar carrito del usuario
    private function getOrCreateCart($user_id) {
        $query = "SELECT id FROM " . $this->tableCarts . " WHERE user_id = :user_id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->execute();

        $cart = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($cart) {
            return $cart['id'];
        }

        // Crear carrito nuevo
        $insert = "INSERT INTO " . $this->tableCarts . " (user_id) VALUES (:user_id)";
        $stmt = $this->conn->prepare($insert);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->execute();
        return $this->conn->lastInsertId();
    }

    // Agregar producto al carrito
    public function addItem($user_id, $product_id, $quantity) {
        $cart_id = $this->getOrCreateCart($user_id);

        // Ver si ya existe ese producto
        $query = "SELECT id, quantity FROM " . $this->tableItems . " WHERE cart_id = :cart_id AND product_id = :product_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":cart_id", $cart_id);
        $stmt->bindParam(":product_id", $product_id);
        $stmt->execute();
        $item = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($item) {
            // Actualizar cantidad
            $newQty = $item['quantity'] + $quantity;
            $update = "UPDATE " . $this->tableItems . " SET quantity = :qty WHERE id = :id";
            $stmt = $this->conn->prepare($update);
            $stmt->bindParam(":qty", $newQty);
            $stmt->bindParam(":id", $item['id']);
            return $stmt->execute();
        } else {
            // Insertar nuevo producto
            $insert = "INSERT INTO " . $this->tableItems . " (cart_id, product_id, quantity) VALUES (:cart_id, :product_id, :qty)";
            $stmt = $this->conn->prepare($insert);
            $stmt->bindParam(":cart_id", $cart_id);
            $stmt->bindParam(":product_id", $product_id);
            $stmt->bindParam(":qty", $quantity);
            return $stmt->execute();
        }
    }

    // Obtener carrito con productos + total
    public function getCart($user_id) {
        $cart_id = $this->getOrCreateCart($user_id);

        $query = "SELECT ci.id as cart_item_id, p.name, p.price, ci.quantity, (p.price * ci.quantity) as subtotal
                  FROM " . $this->tableItems . " ci
                  JOIN products p ON ci.product_id = p.id
                  WHERE ci.cart_id = :cart_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":cart_id", $cart_id);
        $stmt->execute();
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Calcular total
        $total = 0;
        foreach ($items as $item) {
            $total += $item['subtotal'];
        }

        return [
            "items" => $items,
            "total" => $total
        ];
    }

    // Eliminar producto del carrito
    public function removeItem($user_id, $cart_item_id) {
        $cart_id = $this->getOrCreateCart($user_id);
        $query = "DELETE FROM " . $this->tableItems . " WHERE id = :item_id AND cart_id = :cart_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":item_id", $cart_item_id);
        $stmt->bindParam(":cart_id", $cart_id);
        return $stmt->execute();
    }

    // Vaciar carrito completo
    public function clearCart($user_id) {
        $cart_id = $this->getOrCreateCart($user_id);
        $query = "DELETE FROM " . $this->tableItems . " WHERE cart_id = :cart_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":cart_id", $cart_id);
        return $stmt->execute();
    }
}
?>
