<?php
class Category {
    private $conn;
    private $table = "categorias";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Obtener todas las categorías
    public function getAll() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Crear categoría
    public function create($nombre) {
        $query = "INSERT INTO " . $this->table . " (nombre) VALUES (:nombre)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":nombre", $nombre);
        return $stmt->execute();
    }

    // Actualizar categoría
    public function update($id, $nombre) {
        $query = "UPDATE " . $this->table . " SET nombre=:nombre WHERE id=:id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->bindParam(":nombre", $nombre);
        return $stmt->execute();
    }

    // Eliminar categoría
    public function delete($id) {
    $stmt = $this->conn->prepare("DELETE FROM categorias WHERE id = ?");
    return $stmt->execute([$id]);
    }

}
?>
