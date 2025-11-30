<?php
session_start();
if (!isset($_SESSION['id'])) {
    header("location: login.php");
    exit;
}

require_once "lib/Bd.php";
require_once "lib/Footer.php";

try {
    $bd = Bd::pdo();
    $stmt = $bd->query("SELECT USU_ID, USU_ALIAS FROM USUARIO ORDER BY USU_ALIAS");
    $lista = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $render = "";
    if (count($lista) === 0) {
        $render = "<li>No hay usuarios registrados.</li>";
    } else {
        foreach ($lista as $u) {
            $id = $u["USU_ID"];
            $nombre = htmlentities($u["USU_ALIAS"]);
            $render .= "<li>
                        $nombre 
                        <a href='usuario-modifica.php?id=$id'>Editar</a> |
                        <a href='acciones/usuario-elimina.php?id=$id' 
                           onclick='return confirm(\"¿Estás seguro de que quieres eliminar a este usuario?\");'>
                           Eliminar
                        </a>
                    </li>";
        }
    }

} catch (Exception $error) {
    $errorHtml = htmlentities($error->getMessage());
    require "lib/error.php";
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/index_styles.css">
    <title>Panel Principal</title>
</head>

<body>
    <nav>
        <a href="agregar.php">Agregar Nuevo Usuario</a> |
        <a href="acciones/logout.php">Cerrar Sesión</a>
    </nav>
    <h1>Bienvenido, <?= htmlentities($_SESSION['alias']) ?></h1>
    <h2>Lista de Usuarios Registrados</h2>
    <ul><?= $render ?></ul>
    <?php Footer::render(); ?>
</body>

</html>