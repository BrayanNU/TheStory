<?php
// backend/middleware.php
session_start();

// Verifica que el usuario esté logueado
function requireLogin() {
    if (!isset($_SESSION['user_id'])) {
        http_response_code(401);
        echo json_encode(["error" => "No has iniciado sesión"]);
        exit;
    }
}

// Verifica que sea admin
function requireAdmin() {
    requireLogin();
    if ($_SESSION['rol'] !== 'admin') {
        http_response_code(403);
        echo json_encode(["error" => "Acceso denegado. Solo administradores"]);
        exit;
    }
}

// Verifica que sea cliente
function requireCliente() {
    requireLogin();
    if ($_SESSION['rol'] !== 'cliente') {
        http_response_code(403);
        echo json_encode(["error" => "Acceso denegado. Solo clientes"]);
        exit;
    }
}
?>
