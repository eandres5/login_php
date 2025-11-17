<?php
require "conexion.php";

$id = $_POST["id"];
$nombre = $_POST["nombre"];
$correo = $_POST["correo"];
$direccion = $_POST["direccion"];
$telefono = $_POST["telefono"];
$rol = $_POST["rol"] ?? null;

if ($rol) {
    $sql = $conexion->prepare("
        UPDATE usuarios SET nombre=?, correo=?, direccion=?, telefono=?, rol=?
        WHERE id=?
    ");
    $sql->bind_param("sssssi", $nombre, $correo, $direccion, $telefono, $rol, $id);
} else {
    $sql = $conexion->prepare("
        UPDATE usuarios SET nombre=?, correo=?, direccion=?, telefono=?
        WHERE id=?
    ");
    $sql->bind_param("ssssi", $nombre, $correo, $direccion, $telefono, $id);
}

$sql->execute();

header("Location: usuarios.php");
?>
