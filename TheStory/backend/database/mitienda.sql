<?php
$host = "localhost";
$db_name = "mitienda";
$username = "root";  // cambia según tu config
$password = "";

try {
    $conn = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Error en conexión: " . $e->getMessage());
}
?>
