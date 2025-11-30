<?php
require_once dirname(__DIR__) . "/lib/Bd.php";
require_once dirname(__DIR__) . "/lib/recuperaTexto.php";

try {
    $alias = recuperaTexto("alias");
    $clave = recuperaTexto("clave");

    $bd = Bd::pdo();
    $stmt = $bd->prepare("SELECT USU_ID, USU_ALIAS, USU_CLAVE FROM USUARIO WHERE USU_ALIAS = :alias");
    $stmt->execute([":alias" => $alias]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($usuario && password_verify($clave, $usuario['USU_CLAVE'])) {
        session_start();
        $_SESSION['id'] = $usuario['USU_ID'];
        $_SESSION['alias'] = $usuario['USU_ALIAS'];
        header("location: ../index.php");
    } else {
        throw new Exception("Usuario o contraseña incorrectos.");
    }

} catch (Exception $error) {
    $errorHtml = htmlentities($error->getMessage());
    $destino_boton = "../login.php";
    $texto_boton = "Regresar al Login";
    require dirname(__DIR__) . "/lib/error.php";
}