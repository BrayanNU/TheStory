<?php
session_start();
header("Content-Type: application/json");
require_once("../config/db.php");
require_once("../models/User.php");

$user = new User($conn);
$method = $_SERVER['REQUEST_METHOD'];

// ---------- Registro ----------
if ($method === 'POST' && isset($_GET['action']) && $_GET['action'] === 'register') {
    $data = json_decode(file_get_contents("php://input"), true);

    if (!empty($data['name']) && !empty($data['email']) && !empty($data['password'])) {
        if ($user->register($data['name'], $data['email'], $data['password'])) {
            echo json_encode(["success" => true, "message" => "Usuario registrado con éxito"]);
        } else {
            http_response_code(400);
            echo json_encode(["success" => false, "message" => "Error al registrar usuario"]);
        }
    } else {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Datos incompletos"]);
    }
    exit();
}

// ---------- Login ----------
if ($method === 'POST' && isset($_GET['action']) && $_GET['action'] === 'login') {
    $data = json_decode(file_get_contents("php://input"), true);

    $userData = $user->findByEmail($data['email'] ?? '');
    if ($userData && password_verify($data['password'], $userData['password'])) {
        $_SESSION['user_id'] = $userData['id'];
        echo json_encode([
            "success" => true,
            "message" => "Login exitoso",
            "user" => [
                "id" => $userData['id'],
                "name" => $userData['name'],
                "email" => $userData['email']
            ]
        ]);
    } else {
        http_response_code(401);
        echo json_encode(["success" => false, "message" => "Credenciales incorrectas"]);
    }
    exit();
}

// ---------- Logout ----------
if ($method === 'POST' && isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_destroy();
    echo json_encode(["success" => true, "message" => "Sesión cerrada"]);
    exit();
}

// ---------- Perfil ----------
if ($method === 'GET') {
    if (!isset($_SESSION['user_id'])) {
        http_response_code(401);
        echo json_encode(["success" => false, "message" => "No has iniciado sesión"]);
        exit();
    }

    $user_id = $_SESSION['user_id'];
    $query = "SELECT id, name, email, created_at FROM users WHERE id = :id";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(":id", $user_id);
    $stmt->execute();
    $userData = $stmt->fetch(PDO::FETCH_ASSOC);

    echo json_encode($userData);
    exit();
}

// ---------- Método no permitido ----------
http_response_code(405);
echo json_encode(["success" => false, "message" => "Método no permitido"]);
exit();
