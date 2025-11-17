<?php
session_start();
if ($_SESSION["rol"] != "admin") {
    header("Location: dashboard.php");
    exit();
}

require "conexion.php";

$id = $_GET["id"];
$conexion->query("DELETE FROM usuarios WHERE id=$id");

header("Location:usuarios.php");
?>
