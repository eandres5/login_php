<?php
$conexion = new mysqli("localhost", "root", "root", "login_db");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
?>