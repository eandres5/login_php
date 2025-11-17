<?php
session_start();
if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit();
}
?>
<?php include "navbar.php"; ?>

<div class="container mt-4">
    <h2>Bienvenido, <?= $_SESSION["usuario"] ?></h2>

</div>