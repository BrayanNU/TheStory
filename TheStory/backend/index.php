<?php
$uri = $_SERVER['REQUEST_URI'];

if (strpos($uri, '/products') !== false) {
    require 'controllers/productController.php';
    exit();
}
if (strpos($uri, '/users') !== false) {
    require 'controllers/userController.php';
    exit();
}
if (strpos($uri, '/cart') !== false) {
    require 'controllers/cartController.php';
    exit();
}
if (strpos($uri, '/orders') !== false) {
    require 'controllers/orderController.php';
    exit();
}
if (strpos($uri, '/categories') !== false) {
    require 'controllers/categoryController.php';
    exit();
}


http_response_code(404);
echo json_encode(["message" => "Endpoint no encontrado"]);
?>
