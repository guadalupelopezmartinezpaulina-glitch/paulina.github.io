<?php
// Configuración de la conexión
$host = "localhost";
$user = "root";
$pass = ""; // En XAMPP suele estar vacío
$db   = "bd_paqueteria"; // Nombre exacto de tu base de datos

$conexion = new mysqli($host, $user, $pass, $db);

// Verificar si hay error
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Para que acepten tildes y Ñ
$conexion->set_charset("utf8");
?>