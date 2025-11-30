<?php
session_start();
if (!isset($_SESSION['id'])) { header("location: ../login.php"); exit; }

require_once dirname(__DIR__) . "/lib/Bd.php";
require_once dirname(__DIR__) . "/lib/recuperaEntero.php"; 

try {
    $id = recuperaEntero("id"); 
    
    $bd = Bd::pdo();
    $stmt = $bd->prepare("DELETE FROM USUARIO WHERE USU_ID = :id");
    $stmt->execute([":id" => $id]);
    
    header("location: ../index.php");

} catch (Exception $error) {
    $errorHtml = htmlentities($error->getMessage());
    require dirname(__DIR__) . "/lib/error.php";
}