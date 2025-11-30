<?php
session_start();
if (!isset($_SESSION['id'])) {
    header("location: ../login.php");
    exit;
}

require_once dirname(__DIR__) . "/lib/Bd.php";
require_once dirname(__DIR__) . "/lib/recuperaEntero.php";
require_once dirname(__DIR__) . "/lib/recuperaTexto.php";

try {
    $id = recuperaEntero("id");
    $alias = recuperaTexto("alias");
    $clave = recuperaTexto("clave");

    if (strlen($alias) < 1) {
        throw new Exception("El nombre de usuario es obligatorio.");
    }

    $pdo = Bd::pdo();
    
    if (!empty($clave)) {
        $claveHash = password_hash($clave, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE USUARIO SET USU_ALIAS = :alias, USU_CLAVE = :clave WHERE USU_ID = :id");
        $stmt->execute([
            ":alias" => $alias,
            ":clave" => $claveHash,
            ":id" => $id
        ]);
    } else {
        $stmt = $pdo->prepare("UPDATE USUARIO SET USU_ALIAS = :alias WHERE USU_ID = :id");
        $stmt->execute([
            ":alias" => $alias,
            ":id" => $id
        ]);
    }

    header("location: ../index.php");

} catch (Exception $error) {
    $errorHtml = htmlentities($error->getMessage());
    require dirname(__DIR__) . "/lib/error.php";
}
