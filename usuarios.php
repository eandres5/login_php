<?php
session_start();
if ($_SESSION["rol"] != "admin") {
    header("Location: dashboard.php");
    exit();
}

require "conexion.php";
$users = $conexion->query("SELECT * FROM usuarios");
?>
<?php include "navbar.php"; ?>

<div class="container mt-4">
<h3>Usuarios Registrados</h3>

<table class="table table-striped table-bordered">
    <thead class="table-dark">
        <tr>
            <th>ID</th><th>Nombre</th><th>Correo</th>
            <th>Dirección</th><th>Teléfono</th>
            <th>Rol</th><th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php while($u = $users->fetch_assoc()): ?>
        <tr>
            <td><?= $u["id"] ?></td>
            <td><?= $u["nombre"] ?></td>
            <td><?= $u["correo"] ?></td>
            <td><?= $u["direccion"] ?></td>
            <td><?= $u["telefono"] ?></td>
            <td><?= $u["rol"] ?></td>
            <td>
                <a href="editar_usuario.php?id=<?= $u['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
                <a href="eliminar_usuario.php?id=<?= $u['id'] ?>" class="btn btn-danger btn-sm">Eliminar</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

</div>