<?php
header("Content-Type: application/json");
require_once("../config/db.php");
require_once("../models/Product.php");

$product = new Product($conn);
$method = $_SERVER['REQUEST_METHOD'];

// ✅ Detectamos override de método
if ($method === "POST" && isset($_POST["_method"])) {
    $method = strtoupper($_POST["_method"]);
}

switch ($method) {
    case 'GET':
        $stmt = $product->getAll();
        $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($productos);
        break;

    case 'POST': 
        // --- CREAR ---
        if (!isset($_POST['nombre'], $_POST['descripcion'], $_POST['precio'], $_POST['stock'], $_POST['categoria_id'])) {
            echo json_encode(["error" => "Faltan datos"]);
            exit;
        }

        $nombre = $_POST['nombre'];
        $descripcion = $_POST['descripcion'];
        $precio = $_POST['precio'];
        $stock = $_POST['stock'];
        $categoria_id = $_POST['categoria_id'];
        $imagen = null;

        if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
            $targetDir = "../uploads/";
            if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

            $fileName = time() . "_" . basename($_FILES['imagen']['name']);
            $targetFile = $targetDir . $fileName;

            if (move_uploaded_file($_FILES['imagen']['tmp_name'], $targetFile)) {
                $imagen = $fileName;
            }
        }

        $result = $product->create($nombre, $descripcion, $precio, $stock, $categoria_id, $imagen);
        echo json_encode(["success" => $result]);
        break;

    case 'PUT': 
        // --- ACTUALIZAR ---
        if (!isset($_POST['id'], $_POST['nombre'], $_POST['descripcion'], $_POST['precio'], $_POST['stock'], $_POST['categoria_id'])) {
            echo json_encode(["error" => "Faltan datos"]);
            exit;
        }

        $id = $_POST['id'];
        $nombre = $_POST['nombre'];
        $descripcion = $_POST['descripcion'];
        $precio = $_POST['precio'];
        $stock = $_POST['stock'];
        $categoria_id = $_POST['categoria_id'];
        $imagen = null;

        // ✅ si hay nueva imagen, borrar la vieja
        if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
            $oldProduct = $product->getById($id);
            if ($oldProduct && !empty($oldProduct['imagen'])) {
                $oldPath = "../uploads/" . $oldProduct['imagen'];
                if (file_exists($oldPath)) unlink($oldPath);
            }

            $targetDir = "../uploads/";
            if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

            $fileName = time() . "_" . basename($_FILES['imagen']['name']);
            $targetFile = $targetDir . $fileName;

            if (move_uploaded_file($_FILES['imagen']['tmp_name'], $targetFile)) {
                $imagen = $fileName;
            }
        }

        $result = $product->update($id, $nombre, $descripcion, $precio, $stock, $categoria_id, $imagen);
        echo json_encode(["success" => $result]);
        break;

    case 'DELETE':
        if (!isset($_POST['id'])) {
            echo json_encode(["error" => "Falta ID"]);
            exit;
        }

        $id = $_POST['id'];

        $oldProduct = $product->getById($id);
        if ($oldProduct && !empty($oldProduct['imagen'])) {
            $oldPath = "../uploads/" . $oldProduct['imagen'];
            if (file_exists($oldPath)) unlink($oldPath);
        }

        $result = $product->delete($id);
        echo json_encode(["success" => $result]);
        break;


    default:
        echo json_encode(["error" => "Método no permitido"]);
}
?>
