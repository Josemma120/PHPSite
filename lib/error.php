<?php
require_once "Footer.php";
$cssPath = file_exists("css/index_styles.css") ? "css/index_styles.css" : "../css/index_styles.css";
$loginPath = file_exists("login.php") ? "login.php" : "../login.php";
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width">
  <link rel="stylesheet" href="<?= $cssPath ?>">
  <title>
    Error - Formularios
  </title>
</head>

<body>
  <main>
    <h1>Error</h1>
    <p>
      <?= $errorHtml ?>
    </p>
    <a href="<?php echo $destino_boton; ?>" class="btn">
      <?php echo $texto_boton; ?>
    </a>
  </main>
  <?php Footer::render(); ?>
</body>

</html>