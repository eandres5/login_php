<?php
session_start();
require "conexion.php";

$id = $_SESSION["id"];
$sql = $conexion->query("SELECT * FROM usuarios WHERE id=$id");
$usuario = $sql->fetch_assoc();
?>
<?php include "navbar.php"; ?>

<div class="container mt-4">
<h3>Editar Información Personal</h3>

<form action="update_usuario.php" method="POST" class="card p-4 shadow">
    <input type="hidden" name="id" value="<?= $usuario['id'] ?>">

    <label>Nombre</label>
    <input type="text" name="nombre" value="<?= $usuario['nombre'] ?>" class="form-control mb-3">

    <label>Correo</label>
    <input type="email" name="correo" value="<?= $usuario['correo'] ?>" class="form-control mb-3">

    <label>Dirección</label>
    <input type="text" name="direccion" value="<?= $usuario['direccion'] ?>" class="form-control mb-3">

    <label>Teléfono</label>
    <input type="text" name="telefono" value="<?= $usuario['telefono'] ?>" class="form-control mb-3">

    <button class="btn btn-primary">Guardar</button>
</form>

</div>