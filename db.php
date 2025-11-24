<?php
// Datos de conexión
$host = "localhost";
$user = "root";
$pass = "";
$db   = "desarrolloweb_b1";
$port = 3307; // el puerto de MySQL

// Crear conexión
$conn = new mysqli($host, $user, $pass, $db, $port);

// Verificar conexión
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Opcional: establecer charset
$conn->set_charset("utf8mb4");
?>