<?php
session_start();

if ($_SESSION['rol'] !== "admin") {
    header("Location: dashboard.php");
    exit;
}

include "config.php";

$id = $_POST['id'];
$nombre = $_POST['nombre'];
$correo = $_POST['correo'];
$rol = $_POST['rol'];

$stmt = $conexion->prepare("UPDATE usuarios SET nombre=?, correo=?, rol=? WHERE id=?");
$stmt->bind_param("sssi", $nombre, $correo, $rol, $id);
$stmt->execute();

header("Location: usuarios.php");
exit;
?>
