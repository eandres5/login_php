<?php
session_start();
// if (!isset($_SESSION['usuario_id'])) { header("Location: login.php"); exit; }

include "conexion.php";
$id = $_SESSION['usuario_id'];

$stmt = $conexion->prepare("SELECT nombre, correo FROM usuarios WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi Perfil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<?php include "navbar.php"; ?>

<div class="container col-md-6 mt-4">

    <div class="card shadow p-4">

        <h3 class="fw-bold mb-3">Información Personal</h3>

        <form action="perfil_actualizar.php" method="POST">

            <div class="mb-3">
                <label>Nombre</label>
                <input value="<?= $user['nombre'] ?>" type="text" name="nombre" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Correo</label>
                <input value="<?= $user['correo'] ?>" type="email" name="correo" class="form-control" required>
            </div>

            <button class="btn btn-primary w-100">Actualizar</button>

        </form>

    </div>

</div>

</body>
</html>