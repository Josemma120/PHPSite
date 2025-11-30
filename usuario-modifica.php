<?php
session_start();
if (!isset($_SESSION['id'])) {
    header("location: login.php");
    exit;
}

require_once "lib/Bd.php";
require_once "lib/recuperaEntero.php";
require_once "lib/Footer.php";

try {
    $id = recuperaEntero("id");
    $bd = Bd::pdo();
    $stmt = $bd->prepare("SELECT USU_ALIAS FROM USUARIO WHERE USU_ID = :id");
    $stmt->execute([':id' => $id]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$usuario) {
        throw new Exception("Usuario no encontrado.");
    }
    $alias = htmlentities($usuario['USU_ALIAS']);

} catch (Exception $e) {
    $errorHtml = "Error: " . $e->getMessage();
    require "lib/error.php";
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/modificar.css">
    <title>Modificar Usuario</title>
</head>
<body>
    <?php require "navegacion.php"; ?>
    <main>
        <h1>Modificar Usuario</h1>
        <form action="acciones/usuario-actualiza.php" method="post">
            <input type="hidden" name="id" value="<?= $id ?>">
            
            <p>
                <label for="alias">Nombre de Usuario:</label>
                <input type="text" id="alias" name="alias" value="<?= $alias ?>" required>
            </p>
            
            <p>
                <label for="clave">Nueva Contraseña:</label>
                <input type="password" id="clave" name="clave">
                <small>Dejar en blanco para no cambiar la contraseña actual.</small>
            </p>
            
            <button type="submit">Actualizar Usuario</button>
        </form>
    </main>
    <?php Footer::render(); ?>
</body>
</html>
