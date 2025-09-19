<?php
header("Content-Type: application/json");
require_once("../config/db.php");
require_once("../models/Category.php");
require_once("../middleware.php");

$category = new Category($conn);
$method = $_SERVER['REQUEST_METHOD'];

// Soporte para métodos falsos via POST (_method)
if ($method === 'POST' && isset($_POST['_method'])) {
    $method = strtoupper($_POST['_method']);
}


switch ($method) {
    case 'GET':
        echo json_encode($category->getAll());
        break;

    case 'POST': // Crear categoría (solo admin)
        requireAdmin();
        $data = json_decode(file_get_contents("php://input"), true);
        if (!isset($data['nombre'])) {
            echo json_encode(["error" => "Falta nombre"]);
            exit;
        }
        if ($category->create($data['nombre'])) {
            echo json_encode(["message" => "Categoría creada"]);
        } else {
            echo json_encode(["error" => "Error al crear categoría"]);
        }
        break;

    case 'PUT': // Editar categoría (solo admin)
        requireAdmin();
        $data = json_decode(file_get_contents("php://input"), true);
        if ($category->update($data['id'], $data['nombre'])) {
            echo json_encode(["message" => "Categoría actualizada"]);
        } else {
            echo json_encode(["error" => "Error al actualizar categoría"]);
        }
        break;

    case 'DELETE': // Eliminar categoría (solo admin)
        requireAdmin();
        $data = $_POST;
        if (!isset($data['id'])) {
            echo json_encode(["error" => "Falta ID para eliminar"]);
            exit;
        }
        if ($category->delete($data['id'])) {
            echo json_encode(["message" => "Categoría eliminada"]);
        } else {
            echo json_encode(["error" => "Error al eliminar categoría"]);
        }
        break;
}
?>
