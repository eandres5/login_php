<?php
session_start();

if ($_SESSION['rol'] !== "admin") {
    header("Location: dashboard.php");
    exit;
}

include "config.php";

$id = $_GET['id'];

$stmt = $conexion->prepare("DELETE FROM usuarios WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: usuarios.php");
exit;
?>