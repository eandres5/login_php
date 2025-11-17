<?php
session_start();
require "conexion.php";

$id = $_SESSION["id"];
$sql = $conexion->query("SELECT * FROM usuarios WHERE id=$id");
$u = $sql->fetch_assoc();
?>
<?php include "navbar.php"; ?>

<div class="container mt-4">
    <h3>Información Personal</h3>

    <table class="table table-bordered">
        <tr><th>Nombre</th><td><?= $u["nombre"] ?></td></tr>
        <tr><th>Correo</th><td><?= $u["correo"] ?></td></tr>
        <tr><th>Dirección</th><td><?= $u["direccion"] ?></td></tr>
        <tr><th>Teléfono</th><td><?= $u["telefono"] ?></td></tr>
        <tr><th>Creado</th><td><?= $u["fecha_creacion"] ?></td></tr>
        <tr><th>Actualizado</th><td><?= $u["fecha_actualizacion"] ?></td></tr>
    </table>

    <a href="editar_mi_perfil.php" class="btn btn-primary">Editar mi información</a>
</div>