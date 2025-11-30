<?php
session_start();
if (!isset($_SESSION['id'])) {
    header("location: ../login.php");
    exit;
}

require_once "../lib/Bd.php";
require_once "../lib/recuperaTexto.php";

try {
    $alias = recuperaTexto("alias");
    $clave = recuperaTexto("clave");

    if (strlen($alias) < 1 || strlen($clave) < 1) {
        throw new Exception("El nombre y la contraseña son obligatorios.");
    }

    $claveHash = password_hash($clave, PASSWORD_DEFAULT);

    $pdo = Bd::pdo();
    $stmt = $pdo->prepare("INSERT INTO USUARIO (USU_ALIAS, USU_CLAVE) VALUES (:alias, :clave)");
    $stmt->execute([
        ":alias" => $alias,
        ":clave" => $claveHash
    ]);

    header("location: ../index.php");

} catch (Exception $error) {
    if ($error->getCode() == "23000") {
        $errorHtml = "Ese nombre de usuario ya existe.";
        $destino_boton = "../agregar.php";
        $texto_boton = "Intentar con otro nombre";
    } else {
        $errorHtml = htmlentities($error->getMessage());
        $destino_boton = "../index.php";
        $texto_boton = "Regresar al Inicio";
    }

    require "../lib/error.php";
}