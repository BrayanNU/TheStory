<?php
header("Content-Type: application/json");
require_once("../config/db.php");
require_once("../models/User.php");


$user = new User($conn);

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'POST': // login o registro
        $data = json_decode(file_get_contents("php://input"), true);

        if (!isset($data['action'])) {
            echo json_encode(["error" => "Falta el campo 'action'"]);
            exit;
        }

        if ($data['action'] === "login") {
            if (!isset($data['email'], $data['password'])) {
                echo json_encode(["error" => "Faltan datos para login"]);
                exit;
            }

            $result = $user->login($data['email'], $data['password']);
            if ($result) {
                session_start();
                $_SESSION['user_id'] = $result['id'];
                $_SESSION['rol'] = $result['rol'];
                echo json_encode([
                    "message" => "Login exitoso",
                    "rol" => $result['rol'],
                    "nombre" => $result['nombre']
                ]);
            } else {
                echo json_encode(["error" => "Credenciales inválidas"]);
            }
        }

        if ($data['action'] === "register") {
            if (!isset($data['nombre'], $data['email'], $data['password'])) {
                echo json_encode(["error" => "Faltan datos para registro"]);
                exit;
            }

            // Evitar registros duplicados
            if ($user->findByEmail($data['email'])) {
                echo json_encode(["error" => "El correo ya está registrado"]);
                exit;
            }

            $rol = $data['rol'] ?? 'cliente'; // por defecto cliente
            $result = $user->register($data['nombre'], $data['email'], $data['password'], $rol);

            if ($result) {
                echo json_encode(["message" => "Usuario registrado correctamente"]);
            } else {
                echo json_encode(["error" => "Error al registrar usuario"]);
            }
        }
        break;

    
    case 'GET': // Verificar sesión
        session_start();
        if (isset($_SESSION['user_id'])) {
            echo json_encode([
                "loggedIn" => true,
                "user_id" => $_SESSION['user_id'],
                "rol" => $_SESSION['rol']
            ]);
        } else {
            echo json_encode(["loggedIn" => false]);
        }
        break;
        
    case 'DELETE': // logout
        session_start();
        session_destroy();
        echo json_encode(["message" => "Sesión cerrada"]);
        break;
}
?>
