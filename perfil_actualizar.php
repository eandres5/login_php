<?php
session_start();
include "config.php";

$id = $_SESSION['usuario_id'];
$nombre = $_POST['nombre'];
$correo = $_POST['correo'];

$stmt = $conexion->prepare("UPDATE usuarios SET nombre=?, correo=? WHERE id=?");
$stmt->bind_param("ssi", $nombre, $correo, $id);
$stmt->execute();

header("Location: perfil.php");
exit;
?>
