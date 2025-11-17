<?php
session_start();
require "conexion.php";

$correo = $_POST['correo'];
$pass = $_POST['contrasena'];
$captchaIngresado = $_POST['captcha'];

if ($captchaIngresado != $_SESSION['captcha']) {
    $_SESSION['error'] = "Captcha incorrecto.";
    header("Location: login.php");
    exit;
}

$sql = $conexion->prepare("SELECT * FROM usuarios WHERE correo=?");
$sql->bind_param("s", $correo);
$sql->execute();
$result = $sql->get_result();

if ($result->num_rows == 0) {
    header("Location: login.php?error=Usuario no encontrado");
    exit();
}

$user = $result->fetch_assoc();

if (!password_verify($pass, $user["contrasena"])) {
    header("Location: login.php?error=Contraseña incorrecta");
    exit();
}

$_SESSION["usuario"] = $user["nombre"];
$_SESSION["id"] = $user["id"];
$_SESSION["rol"] = $user["rol"];

header("Location: dashboard.php");
?>