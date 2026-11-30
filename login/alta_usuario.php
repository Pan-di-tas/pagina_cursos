<?php
require "base_datos/seguridad.php";
?>

<!doctype html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Alta Usuario</title>
  <link rel="stylesheet" href="estilos.css">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>

  <?php 
  include "componentes/banner.php"; 
  ?>

  <div class="cont_principal">

    <?php 
    include "componentes/menu.php"; 
    ?>

    <div class="cont_contenido2">
      <h2>Alta usuarios</h2>
      <hr class="linea">
      <div class="btn1">
        <a href="usuarios.php">&lt;&lt; Regresar</a>
      </div>
      <div class="cont_form2">
        <form id="formulariocomentarios" action="base_datos/guardar_usuario.php" method="post">
          <input type="text" id="usuario" name="usuario" class="elementos1" placeholder="Nombre del usuario" required>
          <br>
          <input type="password" id="contrasena" name="contrasena" class="elementos1" placeholder="Contraseña" required>
          <br>
          <select name="tipo" id="tipo" class="elementos1 tipo" required>
            <option value="">-- Selecciona tu usuario --</option>
            <option value="usuario1">Administrador</option>
            <option value="usuario2">Usuario 1</option>
            <option value="usuario3">Usuario 2</option>
          </select>
          <button id="btn_validar" type="submit" class="btn_validar1">Guardar Usuario</button>
        </form>
      </div>
    </div>

  </div>

  <script>

    $("#btn_validar").click(function () {

      if ($("#usuario").val().trim() == "") {
        alert("Escribe tu nombre de usuario");
        $("#usuario").focus();
        return false;
      }

      if ($("#contrasena").val().trim() == "") {
        alert("Escribe tu contraseña");
        $("#contrasena").focus();
        return false;
      }

      if ($("#tipo").val().trim() == "") {
        alert("Seleccione el tipo de usuario");
        $("#tipo").focus();
        return false;
      }

    });
  </script>
  <br><br>

</body>
</html>