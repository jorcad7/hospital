<?php
$host = "localhost";
$usuario = "root";
$password = ""; // Por defecto en XAMPP está vacío
$base_datos = "hospital_db";

$conn = new mysqli($host, $usuario, $password, $base_datos);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>