<?php
header("Content-Type: application/json");
require_once("../config/db.php");
require_once("../models/Order.php");
require_once("../middleware.php");

$order = new Order($conn);
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'POST': // Crear pedido (cliente)
        requireCliente();
        $data = json_decode(file_get_contents("php://input"), true);
        if ($order->create($_SESSION['user_id'], $data)) {
            echo json_encode(["message" => "Pedido creado"]);
        } else {
            echo json_encode(["error" => "Error al crear pedido"]);
        }
        break;

    case 'GET': // Listar pedidos
        if ($_SESSION['rol'] === 'admin') {
            echo json_encode($order->getAll()); // admin ve todos
        } else {
            requireCliente();
            echo json_encode($order->getByUser($_SESSION['user_id'])); // cliente ve los suyos
        }
        break;

    case 'PUT': // Cambiar estado (SOLO ADMIN)
        requireAdmin();
        $data = json_decode(file_get_contents("php://input"), true);
        if ($order->updateStatus($data['id'], $data['status'])) {
            echo json_encode(["message" => "Estado actualizado"]);
        } else {
            echo json_encode(["error" => "Error al actualizar estado"]);
        }
        break;
}
?>
