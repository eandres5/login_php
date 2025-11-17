<?php
require "conexion.php";

$nombre = $_POST["nombre"];
$correo = $_POST["correo"];
$direccion = $_POST["direccion"];
$telefono = $_POST["telefono"];
$pass = $_POST["contrasena"];

$hash = password_hash($pass, PASSWORD_BCRYPT);

$sql = $conexion->prepare("
    INSERT INTO usuarios(nombre, correo, contrasena, direccion, telefono, rol)
    VALUES (?, ?, ?, ?, ?, 'usuario')
");
$sql->bind_param("sssss", $nombre, $correo, $hash, $direccion, $telefono);

if ($sql->execute()) {
    header("Location: login.php");
} else {
    header("Location: register.php?error=El correo ya está registrado");
}
?>