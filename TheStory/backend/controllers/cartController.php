<?php
header("Content-Type: application/json");
require_once("../config/db.php");
require_once("../models/Cart.php");

$cart = new Cart($conn);

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? null;

switch ($method) {
    case 'POST':
        // Agregar producto al carrito
        if ($action === 'add') {
            $data = json_decode(file_get_contents("php://input"), true);
            if (!isset($data['user_id'], $data['product_id'], $data['quantity'])) {
                http_response_code(400);
                echo json_encode(["error" => "Faltan parámetros"]);
                exit;
            }

            $result = $cart->addItem($data['user_id'], $data['product_id'], $data['quantity']);
            echo json_encode(["success" => $result]);
        }
        break;

    case 'GET':
        // Obtener carrito
        if (isset($_GET['user_id'])) {
            $result = $cart->getCart($_GET['user_id']);
            echo json_encode($result);
        } else {
            http_response_code(400);
            echo json_encode(["error" => "Se requiere user_id"]);
        }
        break;

    case 'DELETE':
        // Eliminar producto o vaciar carrito
        parse_str(file_get_contents("php://input"), $data);

        if ($action === 'remove') {
            if (!isset($data['user_id'], $data['cart_item_id'])) {
                http_response_code(400);
                echo json_encode(["error" => "Faltan parámetros"]);
                exit;
            }
            $result = $cart->removeItem($data['user_id'], $data['cart_item_id']);
            echo json_encode(["success" => $result]);

        } elseif ($action === 'clear') {
            if (!isset($data['user_id'])) {
                http_response_code(400);
                echo json_encode(["error" => "Se requiere user_id"]);
                exit;
            }
            $result = $cart->clearCart($data['user_id']);
            echo json_encode(["success" => $result]);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(["error" => "Método no permitido"]);
}
?>
