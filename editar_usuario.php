<?php
session_start();
if ($_SESSION["rol"] != "admin") {
    header("Location: dashboard.php");
    exit();
}

require "conexion.php";

$id = $_GET["id"];
$sql = $conexion->query("SELECT * FROM usuarios WHERE id=$id");
$u = $sql->fetch_assoc();
?>
<?php include "navbar.php"; ?>

<div class="container mt-4">
<h3>Editar Usuario</h3>

<form action="update_usuario.php" method="POST" class="card p-4 shadow">
    <input type="hidden" name="id" value="<?= $u["id"] ?>">

    <label>Nombre</label>
    <input type="text" name="nombre" value="<?= $u["nombre"] ?>" class="form-control mb-3">

    <label>Correo</label>
    <input type="email" name="correo" value="<?= $u["correo"] ?>" class="form-control mb-3">

    <label>Dirección</label>
    <input type="text" name="direccion" value="<?= $u["direccion"] ?>" class="form-control mb-3">

    <label>Teléfono</label>
    <input type="text" name="telefono" value="<?= $u["telefono"] ?>" class="form-control mb-3">

    <label>Rol</label>
    <select name="rol" class="form-select mb-3">
        <option value="admin" <?= $u["rol"]=="admin"?"selected":"" ?>>Administrador</option>
        <option value="usuario" <?= $u["rol"]=="usuario"?"selected":"" ?>>Usuario</option>
    </select>

    <button class="btn btn-primary">Actualizar</button>
</form>

</div>
