<?php
session_start();
if (!isset($_SESSION['id'])) {
    header("location: login.php");
    exit;
}
require_once "lib/Footer.php";
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/modificar.css">
    <title>Agregar Usuario</title>
</head>

<body>
    <?php require "navegacion.php"; ?>
    <main>
        <h1>Registrar Nuevo Usuario</h1>
        <form action="acciones/usuario-guarda.php" method="post">
            <p>
                <label type="text" for="alias">Nombre Usuario *</label>
                <input type="text" id="alias" name="alias" required>
            </p>
            <p>
                <label for="clave">Contraseña *</label>
                <input id="clave" type="password" name="clave" required>
            </p>
            <button type="submit">Guardar Usuario</button>
        </form>
    </main>
    <?php Footer::render(); ?>
</body>

</html>