<?php
$error = $_GET['error'] ?? null;
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Registro</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>

<body class="bg-light d-flex justify-content-center align-items-center vh-100">

<div class="card shadow-lg p-4" style="width: 450px;">
<h3 class="text-center mb-3">Crear Cuenta</h3>

<form action="register_procesar.php" method="POST" onsubmit="return validarPassword();">

    <div class="mb-3">
        <label>Nombre</label>
        <input type="text" name="nombre" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Correo</label>
        <input type="email" name="correo" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Dirección</label>
        <input type="text" name="direccion" class="form-control">
    </div>

    <div class="mb-3">
        <label>Teléfono</label>
        <input type="text" name="telefono" class="form-control">
    </div>

    <div class="mb-3">
        <label>Contraseña</label>
        <input type="password" id="password" name="contrasena" class="form-control" required>
        <small class="text-muted">
            Debe tener mínimo 8 caracteres, incluir mayúsculas, minúsculas, números y un carácter especial.
        </small>
    </div>

    <button class="btn btn-success w-100">Registrarse</button>

</form>

<div class="text-center mt-3">
    <a href="login.php">Volver</a>
</div>
</div>

<script>
function validarPassword() {
    let p = document.getElementById("password").value;

    const regex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/;

    if (!regex.test(p)) {
        Swal.fire({
            icon: "error",
            title: "Contraseña inválida",
            text: "Debe cumplir los requisitos de seguridad"
        });
        return false;
    }
    return true;
}
</script>

<?php if ($error): ?>
<script>
Swal.fire({ icon:"error", title:"Error", text:"<?= $error ?>" });
</script>
<?php endif; ?>

</body>
</html>