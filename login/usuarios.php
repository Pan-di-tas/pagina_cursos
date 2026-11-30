<?php
require "base_datos/seguridad.php";
?>

<!doctype html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Usuarios</title>
  <link rel="stylesheet" href="estilos.css">
</head>

<body>

  <?php 
  include "componentes/banner.php"; 
  ?>

  <div class="cont_principal">

    <?php 
    include "componentes/menu.php"; 
    ?>

    <div class="cont_contenido1">
      <h2>Usuarios</h2>
      <hr class="linea">
      <div class="btn">
        <a href="ver_usuario.php">Ver usuarios</a>
        <a href="alta_usuario.php">Alta usuarios</a>
      </div>
    </div>
  </div>
  <br><br>

</body>
</html>