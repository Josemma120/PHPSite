<?php
require_once "lib/Footer.php";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Entrar al Sistema</title>
    <link rel="stylesheet" href="css/login_styles.css">
</head>
<body>
    <main>
        <form action="acciones/validar-login.php" method="post">
            <h1>Iniciar Sesión</h1>
            <p>
                <label>
                    Usuario
                    <input type="text" name="alias" required placeholder="Ingresa tu usuario">
                </label>
            </p>
            <p>
                <label>
                    Contraseña
                    <input type="password" name="clave" required placeholder="••••••••">
                </label>
            </p>
            <button type="submit">Entrar</button>
        </form>
    </main>
    <?php Footer::render(); ?>
</body>
</html>