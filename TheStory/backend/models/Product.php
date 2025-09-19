<?php
class Product {
    private $conn;
    private $table = "productos";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Obtener todos los productos con categoría
    public function getAll() {
        $query = "SELECT p.id, p.nombre, p.descripcion, p.precio, p.stock, p.imagen, 
                         p.categoria_id, c.nombre AS categoria_nombre
                  FROM " . $this->table . " p
                  LEFT JOIN categorias c ON p.categoria_id = c.id";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Crear producto
    public function create($nombre, $descripcion, $precio, $stock, $categoria_id, $imagen) {
        $query = "INSERT INTO " . $this->table . " 
                  (nombre, descripcion, precio, stock, categoria_id, imagen) 
                  VALUES (:nombre, :descripcion, :precio, :stock, :categoria_id, :imagen)";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":nombre", $nombre);
        $stmt->bindParam(":descripcion", $descripcion);
        $stmt->bindParam(":precio", $precio);
        $stmt->bindParam(":stock", $stock);
        $stmt->bindParam(":categoria_id", $categoria_id);
        $stmt->bindParam(":imagen", $imagen);

        return $stmt->execute();
    }

    // Actualizar producto
    public function update($id, $nombre, $descripcion, $precio, $stock, $categoria_id, $imagen = null) {
        if ($imagen) {
            $query = "UPDATE " . $this->table . " 
                      SET nombre = :nombre, descripcion = :descripcion, precio = :precio, 
                          stock = :stock, categoria_id = :categoria_id, imagen = :imagen
                      WHERE id = :id";
        } else {
            $query = "UPDATE " . $this->table . " 
                      SET nombre = :nombre, descripcion = :descripcion, precio = :precio, 
                          stock = :stock, categoria_id = :categoria_id
                      WHERE id = :id";
        }

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":nombre", $nombre);
        $stmt->bindParam(":descripcion", $descripcion);
        $stmt->bindParam(":precio", $precio);
        $stmt->bindParam(":stock", $stock);
        $stmt->bindParam(":categoria_id", $categoria_id);
        $stmt->bindParam(":id", $id);
        if ($imagen) {
            $stmt->bindParam(":imagen", $imagen);
        }

        return $stmt->execute();
    }

    // Eliminar producto
    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }

    // Obtener producto por ID
    public function getById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>
